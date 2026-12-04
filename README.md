# uiskz/ui

Classes to build the field descriptors that the Core UI front-end consumes.

The backend describes every form or list field: its type, control, validation, visibility and dependencies. The front-end renders it from that description. This package gives a fluent builder for those descriptors, so you don't have to write the arrays by hand.

## Requirements

- PHP 8.3 or later
- `ext-mbstring`

## Installation

```bash
composer require uiskz/ui
```

## Usage

```php
use Uiskz\Ui\Field;

$fields = [
    Field::make('name', 'Name')
        ->required()
        ->maxLength(255)
        ->placeholder('Enter a name')
        ->toArray(),

    Field::make('age', 'Age')
        ->int()
        ->default(18)
        ->toArray(),

    Field::make('status', 'Status')
        ->dropdown([
            Field::option('active', 'Active'),
            Field::option('blocked', 'Blocked'),
        ])
        ->default('active')
        ->toArray(),

    Field::make('companyId', 'Company')
        ->ref('company')
        ->hiddenList()
        ->toArray(),

    Field::make('description', 'Description')
        ->wysiwyg()
        ->hint('Shown on the public page')
        ->toArray(),
];
```

`toArray()` returns the array the front-end expects. `id`, `title` and `type` are always present. Every other key appears only when you set it. For example, the `name` field above becomes:

```php
[
    'id' => 'name',
    'title' => 'Name',
    'type' => 'string',
    'required' => true,
    'maxLength' => 255,
    'placeholder' => 'Enter a name',
]
```

### Value types

The field's `type` defaults to `string`.

| Method | `type` |
|---|---|
| `string()` | `string` |
| `int()` | `int` |
| `ref(string $refID)` | `ref`, also sets `refID` |
| `type(Field::TYPE_PASSWORD)` | `password` |
| `type(Field::TYPE_CHECKBOX)` | `checkbox` |

### Control types

| Method | `controlType` |
|---|---|
| `dropdown(array $values)` | `dropdown`, also sets `values` |
| `wysiwyg()` | `wysiwyg` |
| `controlType(Field::CONTROL_TEXTAREA)` | `textarea` |

Build dropdown options with `Field::option($id, $label)`, which returns `['id' => $id, 'label' => $label]`. To set options without changing the control type, use `values(array $values)`.

### Other options

| Method | Key | Purpose |
|---|---|---|
| `required(bool = true)` | `required` | The field must be filled in |
| `default(mixed)` | `default` | Default value; also emitted when set to `null` |
| `readonly(bool = true)` | `readonly` | The field can't be edited |
| `hidden(bool = true)` | `hidden` | Hide the field |
| `hiddenList(bool = true)` | `hiddenList` | Hide the field in lists |
| `hiddenLookup(bool = true)` | `hiddenLookup` | Hide the field in lookups |
| `owner(bool = true)` | `owner` | Mark the field as the owner field |
| `maxLength(int)` | `maxLength` | Maximum value length |
| `pattern(string)` | `pattern` | Validation pattern |
| `placeholder(string)` | `placeholder` | Placeholder text |
| `hint(string)` | `hint` | Help text shown with the field |
| `cssClass(string)` | `class` | CSS class for the control |
| `uploadURL(string)` | `uploadURL` | URL for file uploads |

### Refreshing a value from the backend

A field can ask the front-end to reload its value from the backend when another field on the form changes:

```php
Field::make('currency', 'Currency')
    ->readonly()
    ->refreshOn('companyId')         // reload when this form attribute changes
    ->refreshRef('company')          // entity to read the value from
    ->refreshPk('companyId')         // form attribute that holds that entity's primary key
    ->refreshAttribute('currency')   // attribute of the entity to load into this field
    ->toArray();
```

These set the keys `refreshOn`, `refreshRef`, `refreshPk` and `refreshAttribute`.

### Array keys

The array keys are available as constants (`Field::KEY_ID`, `Field::KEY_TITLE`, `Field::KEY_REQUIRED`, ...). Use them when you need to read or change a descriptor after building it.

## License

MIT
