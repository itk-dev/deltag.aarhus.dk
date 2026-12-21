<?php

namespace Drupal\hoeringsportal_dialogue_report\Helper;

use Drupal\comment\CommentInterface;
use Drupal\Core\Database\Connection;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\node\NodeInterface;

/**
 * Gathers the data needed for a dialogue report.
 *
 * Every database query the report needs lives on this class.
 */
class ReportHelper {

  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManager,
    protected Connection $database,
  ) {
  }

  /**
   * Build the full report data for a dialogue.
   *
   * A proposal with several categories is listed, and counted, under each of
   * them, so category totals can add up to more than the dialogue's totals.
   * Only categories offered by the dialogue are used.
   *
   * A category's interactions are its proposals, their agree votes and their
   * comments; a proposal's are its agree votes and comments. Categories are
   * sorted by interactions, most first, and so are the proposals in each.
   *
   * @param \Drupal\node\NodeInterface $dialogue
   *   A dialogue node.
   *
   * @return array
   *   Categories, keyed by taxonomy term id, each an array with:
   *   - term: TermInterface.
   *   - proposal_count, like_count, comment_count, interaction_count: int.
   *   - interaction_share: int, the category's percentage of all categories'
   *     interactions; the shares add up to 100 (unless there are none).
   *   - proposals: list of arrays with node, like_count, comment_count,
   *     category_count (number of categories it is listed under) and
   *     comments (tree).
   */
  public function build(NodeInterface $dialogue): array {
    $categories = $this->getCategories($dialogue);
    $offeredCategoryIds = array_map(static fn($term) => (int) $term->id(), $categories);
    $proposals = $this->getProposals($dialogue);
    $proposalIds = array_keys($proposals);

    $proposalLikeCounts = $this->getProposalLikeCounts($proposalIds);
    $commentsByProposal = $this->getCommentsByProposal($proposalIds);

    $allCommentIds = [];
    foreach ($commentsByProposal as $comments) {
      foreach ($comments as $comment) {
        $allCommentIds[] = (int) $comment->id();
      }
    }
    $commentLikeCounts = $this->getCommentLikeCounts($allCommentIds);

    $entriesByCategory = [];
    foreach ($proposals as $nid => $proposal) {
      $proposalCategoryIds = array_map('intval', array_column($proposal->get('field_dialogue_proposal_category')->getValue(), 'target_id'));
      $categoryIds = array_values(array_intersect($offeredCategoryIds, $proposalCategoryIds));
      if ([] === $categoryIds) {
        continue;
      }

      $commentTree = $this->buildCommentTree($commentsByProposal[$nid] ?? [], $commentLikeCounts);
      $entry = [
        'node' => $proposal,
        'like_count' => (int) ($proposalLikeCounts[$nid] ?? 0),
        'comment_count' => $this->countComments($commentTree),
        'category_count' => count($categoryIds),
        'comments' => $commentTree,
      ];
      foreach ($categoryIds as $tid) {
        $entriesByCategory[$tid][] = $entry;
      }
    }

    $report = [];
    foreach ($categories as $term) {
      $tid = (int) $term->id();
      $entries = $entriesByCategory[$tid] ?? [];
      // Most interactions first; usort is stable, so ties stay oldest first.
      usort($entries, static fn(array $a, array $b): int => ($b['like_count'] + $b['comment_count']) <=> ($a['like_count'] + $a['comment_count']));
      $likeCount = array_sum(array_column($entries, 'like_count'));
      $commentCount = array_sum(array_column($entries, 'comment_count'));
      $report[$tid] = [
        'term' => $term,
        'proposal_count' => count($entries),
        'like_count' => $likeCount,
        'comment_count' => $commentCount,
        'interaction_count' => count($entries) + $likeCount + $commentCount,
        'proposals' => $entries,
      ];
    }

    $shares = $this->getShares(array_map(static fn(array $category): int => $category['interaction_count'], $report));
    foreach ($report as $tid => &$category) {
      $category['interaction_share'] = $shares[$tid] ?? 0;
    }
    unset($category);

    // Most interactions first; uasort is stable, so ties keep the dialogue's
    // order.
    uasort($report, static fn(array $a, array $b): int => $b['interaction_count'] <=> $a['interaction_count']);

    return $report;
  }

  /**
   * Get whole percentages of a total that add up to 100.
   *
   * Rounding each percentage on its own can add up to 99 or 101. Instead,
   * every value gets its rounded-down percentage, and the points left go to
   * the values with the largest remainders (the largest remainder method).
   *
   * @param array<int|string, int> $values
   *   The values, keyed by anything.
   *
   * @return array<int|string, int>
   *   The percentages, with the values' keys; all 0 if the values add up to 0.
   */
  private function getShares(array $values): array {
    $total = array_sum($values);
    if ($total <= 0) {
      return array_map(static fn(): int => 0, $values);
    }

    $shares = [];
    $remainders = [];
    foreach ($values as $key => $value) {
      $exact = 100 * $value / $total;
      $shares[$key] = (int) floor($exact);
      $remainders[$key] = $exact - $shares[$key];
    }

    arsort($remainders);
    $left = 100 - array_sum($shares);
    foreach (array_keys($remainders) as $key) {
      if ($left <= 0) {
        break;
      }
      $shares[$key]++;
      $left--;
    }

    return $shares;
  }

  /**
   * Get the proposal categories offered by a dialogue.
   *
   * @return \Drupal\taxonomy\TermInterface[]
   *   The categories.
   */
  private function getCategories(NodeInterface $dialogue): array {
    return $dialogue->get('field_dialogue_proposal_category')->referencedEntities();
  }

  /**
   * Get the published proposals the current user may view, oldest first.
   *
   * Published status is filtered explicitly as well: access checks alone let
   * admins and users who may view unpublished content see it.
   *
   * @return array<int, \Drupal\node\NodeInterface>
   *   Proposal nodes keyed by node id.
   */
  private function getProposals(NodeInterface $dialogue): array {
    $storage = $this->entityTypeManager->getStorage('node');
    $ids = $storage->getQuery()
      ->accessCheck(TRUE)
      ->condition('status', NodeInterface::PUBLISHED)
      ->condition('type', 'dialogue_proposal')
      ->condition('field_dialogue', $dialogue->id())
      ->sort('created')
      ->sort('nid')
      ->execute();

    if ([] === $ids) {
      return [];
    }

    return $storage->loadMultiple($ids);
  }

  /**
   * Get support_proposal like counts, keyed by proposal node id.
   *
   * @param int[] $nids
   *   Proposal node ids.
   *
   * @return array<int, int>
   *   Like counts keyed by node id.
   */
  private function getProposalLikeCounts(array $nids): array {
    return $this->getFlagCounts('support_proposal', $nids);
  }

  /**
   * Get support_comment like counts, keyed by comment id.
   *
   * @param int[] $cids
   *   Comment ids.
   *
   * @return array<int, int>
   *   Like counts keyed by comment id.
   */
  private function getCommentLikeCounts(array $cids): array {
    return $this->getFlagCounts('support_comment', $cids);
  }

  /**
   * Get flag counts for a set of entity ids.
   *
   * @param string $flagId
   *   The flag id.
   * @param int[] $entityIds
   *   The flagged entity ids.
   *
   * @return array<int, int>
   *   Counts keyed by entity id.
   */
  private function getFlagCounts(string $flagId, array $entityIds): array {
    if ([] === $entityIds) {
      return [];
    }

    return $this->database->select('flag_counts', 'fc')
      ->fields('fc', ['entity_id', 'count'])
      ->condition('flag_id', $flagId)
      ->condition('entity_id', $entityIds, 'IN')
      ->execute()
      ->fetchAllKeyed();
  }

  /**
   * Get published comments the current user may view, grouped by proposal id.
   *
   * @param int[] $proposalIds
   *   Proposal node ids.
   *
   * @return array<int, \Drupal\comment\CommentInterface[]>
   *   Comments keyed by the proposal node id they belong to.
   */
  private function getCommentsByProposal(array $proposalIds): array {
    if ([] === $proposalIds) {
      return [];
    }

    $storage = $this->entityTypeManager->getStorage('comment');
    $ids = $storage->getQuery()
      ->accessCheck(TRUE)
      ->condition('status', CommentInterface::PUBLISHED)
      ->condition('entity_type', 'node')
      ->condition('field_name', 'field_comments')
      ->condition('entity_id', $proposalIds, 'IN')
      ->sort('created')
      ->sort('cid')
      ->execute();

    if ([] === $ids) {
      return [];
    }

    $grouped = [];
    foreach ($storage->loadMultiple($ids) as $comment) {
      /** @var \Drupal\comment\CommentInterface $comment */
      $grouped[(int) $comment->getCommentedEntityId()][] = $comment;
    }

    return $grouped;
  }

  /**
   * Build a parent/child comment tree from a flat list of comments.
   *
   * @param \Drupal\comment\CommentInterface[] $comments
   *   All comments for one proposal.
   * @param array<int, int> $likeCounts
   *   Comment like counts, keyed by comment id.
   *
   * @return array
   *   List of ['comment' => CommentInterface, 'like_count' => int,
   *   'children' => [...]], top-level first.
   */
  private function buildCommentTree(array $comments, array $likeCounts): array {
    $byParent = [];
    foreach ($comments as $comment) {
      /** @var \Drupal\comment\CommentInterface $comment */
      $parentId = (int) ($comment->getParentComment()?->id() ?? 0);
      $byParent[$parentId][] = $comment;
    }

    $build = function (int $parentId) use (&$build, $byParent, $likeCounts): array {
      $nodes = [];
      foreach ($byParent[$parentId] ?? [] as $comment) {
        $cid = (int) $comment->id();
        $nodes[] = [
          'comment' => $comment,
          'like_count' => (int) ($likeCounts[$cid] ?? 0),
          'children' => $build($cid),
        ];
      }
      return $nodes;
    };

    return $build(0);
  }

  /**
   * Count all comments in a tree, including nested replies.
   */
  private function countComments(array $tree): int {
    $count = 0;
    foreach ($tree as $node) {
      $count += 1 + $this->countComments($node['children']);
    }
    return $count;
  }

}
