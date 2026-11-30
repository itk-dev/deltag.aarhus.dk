<?php

namespace Drupal\hoeringsportal_data\Plugin\views\row;

use Drupal\Component\Utility\Html;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\rest\Plugin\views\row\DataFieldRow;
use Drupal\views\Attribute\ViewsRow;
use Drupal\views\Plugin\views\display\DisplayPluginBase;
use Drupal\views\Plugin\views\field\EntityField;
use Drupal\views\ViewExecutable;

/**
 * Data field row that can output multi-value fields as arrays.
 *
 * Core's "data_field" row either joins rendered values into a single string
 * or outputs raw values (e.g. term ids). This row adds an "As array" option
 * that outputs each rendered field item (e.g. a term label) as an array item.
 *
 * @ingroup views_row_plugins
 */
#[ViewsRow(
  id: 'hoeringsportal_data_field',
  title: new TranslatableMarkup('Fields (with array support)'),
  help: new TranslatableMarkup('Use fields as row data, optionally rendering multi-value fields as arrays.'),
  display_types: ['data']
)]
class DataFieldArrayRow extends DataFieldRow {

  /**
   * Field ids that must be output as arrays.
   *
   * @var array
   */
  protected array $asArrayOptions = [];

  /**
   * {@inheritdoc}
   */
  public function init(ViewExecutable $view, DisplayPluginBase $display, ?array &$options = NULL) {
    parent::init($view, $display, $options);

    if (!empty($this->options['field_options'])) {
      $this->asArrayOptions = array_filter(static::extractFromOptionsArray('as_array', (array) $this->options['field_options']));
    }
  }

  /**
   * {@inheritdoc}
   */
  public function buildOptionsForm(&$form, FormStateInterface $form_state) {
    parent::buildOptionsForm($form, $form_state);

    $form['field_options']['#header'][] = $this->t('As array');

    $options = $this->options['field_options'];
    foreach ($this->view->display_handler->getOption('fields') ?: [] as $id => $field) {
      if (!isset($form['field_options'][$id])) {
        continue;
      }
      $form['field_options'][$id]['as_array'] = [
        '#title' => $this->t('Output @id as array', ['@id' => $id]),
        '#title_display' => 'invisible',
        '#type' => 'checkbox',
        '#default_value' => $options[$id]['as_array'] ?? FALSE,
      ];
    }
  }

  /**
   * {@inheritdoc}
   */
  public function render($row) {
    $output = parent::render($row);

    foreach ($this->asArrayOptions as $id => $asArray) {
      $field = $this->view->field[$id] ?? NULL;
      // Raw output takes precedence, and only entity fields have items.
      if (!$field instanceof EntityField
        || !empty($this->rawOutputOptions[$id])
        || !empty($field->options['exclude'])) {
        continue;
      }

      $values = [];
      foreach ($field->getItems($row) as $item) {
        $rendered = (string) $this->getRenderer()->render($item['rendered']);
        // The JSON consumer wants plain text, not escaped markup.
        $value = trim(Html::decodeEntities(strip_tags($rendered)));
        if ('' !== $value) {
          $values[] = $value;
        }
      }

      $output[$this->getFieldKeyAlias($id)] = $values;
    }

    return $output;
  }

}
