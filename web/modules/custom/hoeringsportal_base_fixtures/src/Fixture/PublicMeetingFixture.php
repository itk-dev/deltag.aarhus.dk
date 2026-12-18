<?php

namespace Drupal\hoeringsportal_base_fixtures\Fixture;

use Drupal\content_fixtures\Fixture\AbstractFixture;
use Drupal\content_fixtures\Fixture\DependentFixtureInterface;
use Drupal\content_fixtures\Fixture\FixtureGroupInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Session\AccountSwitcherInterface;
use Drupal\datetime\Plugin\Field\FieldType\DateTimeItemInterface;
use Drupal\node\Entity\Node;
use Drupal\node\NodeInterface;

/**
 * Public meetings with manual signup.
 *
 * These don't talk to pretix: itk_pretix only synchronizes meetings with
 * pretix dates. The meetings with pretix signup are in
 * hoeringsportal_public_meeting_pretix_fixtures, which can be left out when
 * pretix isn't running.
 *
 * @package Drupal\hoeringsportal_base_fixtures\Fixture
 */
final class PublicMeetingFixture extends AbstractFixture implements DependentFixtureInterface, FixtureGroupInterface {

  public function __construct(
    private readonly AccountSwitcherInterface $accountSwitcher,
  ) {
  }

  /**
   * {@inheritdoc}
   */
  public function load() {
    // Authenticate to make sure that hoeringsportal_public_meeting_node_presave
    // does it's job.
    $user = $this->getReference('user:public_meeting_editor');
    assert($user instanceof AccountInterface);
    $this->accountSwitcher->switchTo($user);

    $node = self::createBaseMeeting($this);
    $this->addReference('public_meeting:fixture-1', $node);
    $node->save();

    // Create a copy in the future.
    $node = $node->createDuplicate();
    $node->setTitle('Future public meeting with manual signup');
    $node->set('field_registration_deadline', (new \DateTimeImmutable('today + 12 hours + 4 years'))->format(DateTimeItemInterface::DATETIME_STORAGE_FORMAT));
    $node->set('field_last_meeting_time', (new \DateTimeImmutable('today + 19 hours + 4 years'))->format(DateTimeItemInterface::DATETIME_STORAGE_FORMAT));
    $node->set('field_last_meeting_time_end', (new \DateTimeImmutable('today + 21 hours + 4 years'))->format(DateTimeItemInterface::DATETIME_STORAGE_FORMAT));
    $this->addReference('public_meeting:fixture-future', $node);
    $node->save();
  }

  /**
   * Creates the (unsaved) public meeting with manual signup.
   *
   * Also the starting point for the meetings with pretix signup.
   *
   * @param \Drupal\content_fixtures\Fixture\AbstractFixture $fixture
   *   The fixture to get references from.
   *
   * @return \Drupal\node\NodeInterface
   *   The public meeting.
   */
  public static function createBaseMeeting(AbstractFixture $fixture): NodeInterface {
    return Node::create([
      'type' => 'public_meeting',
      'title' => 'Public meeting with manual signup',
      'status' => NodeInterface::PUBLISHED,
      'field_teaser' => 'A public meeting',
      'field_description' => 'Description of the public meeting.',
      'field_area' => [
        $fixture->getReference('area:Hele kommunen'),
      ],
      'field_type' => [
        $fixture->getReference('type:Klima'),
      ],
      'field_contact' => 'Contact info',
      'field_content_state' => 'active',
      'field_email_address' => 'a@a.dk',
      'field_media_document' => [[$fixture->getReference('media_library:Fil:MTM')]],
      'field_media_image_single' => [
        ['target_id' => $fixture->getReference('media:Large1')->id()],
      ],
      'field_pretix_event_settings' => [
        'template_event' => 'template-series',
        'contact_mail' => 'info@example.com',
        'synchronize_event' => TRUE,
      ],
      'field_email' => 'parent@test.dk ',
      'field_signup_selection' => 'manual',
      'field_signup_text' => 'field_signup_text',
      'field_signup_link' => [
        'uri' => 'https://example.com/sign-up/',
        'title' => 'Sign up for public meeting',
      ],
      'field_registration_deadline' => (new \DateTimeImmutable('2025-01-01T18:00:00+0100'))->format(DateTimeItemInterface::DATETIME_STORAGE_FORMAT),
      'field_last_meeting_time' => (new \DateTimeImmutable('2025-01-01T19:00:00+0100'))->format(DateTimeItemInterface::DATETIME_STORAGE_FORMAT),
      'field_last_meeting_time_end' => (new \DateTimeImmutable('2025-01-01T21:00:00+0100'))->format(DateTimeItemInterface::DATETIME_STORAGE_FORMAT),

      'field_map' => [
        'type' => 'point',
        'data' => '{"type":"Feature","properties":[],"geometry":{"type":"Point","coordinates":[11.704067337123801,56.19625173058858]}}',
        'point' => '{"type":"FeatureCollection","crs":{"type":"name","properties":{"name":"urn:ogc:def:crs:EPSG::4326"}},"features":[{"type":"Feature","properties":{},"geometry":{"type":"Point","coordinates":[11.704067337123801,56.19625173058858]}}]}',
      ],

      'field_department' => [
        $fixture->getReference('department:Department 1')->id(),
        $fixture->getReference('department:Department 2')->id(),
      ],
    ]);
  }

  /**
   * {@inheritdoc}
   */
  public function getDependencies() {
    return [
      MediaFixture::class,
      ParagraphFixture::class,
      TermAreaFixture::class,
      TermDepartmentFixture::class,
      TermTypeFixture::class,
      PretixConfigFixture::class,
      UserFixture::class,
      DecisionFixture::class,
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function getGroups() {
    return ['nodes'];
  }

}
