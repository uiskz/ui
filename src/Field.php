<?php
declare(strict_types=1);

namespace Uiskz\Ui;

class Field
{
    /**
     * Array keys of a field descriptor.
     */
    public const string KEY_ID = 'id';
    public const string KEY_TITLE = 'title';
    public const string KEY_TYPE = 'type';
    public const string KEY_CONTROL_TYPE = 'controlType';
    public const string KEY_VALUES = 'values';
    public const string KEY_REQUIRED = 'required';
    public const string KEY_DEFAULT = 'default';
    public const string KEY_LABEL = 'label';
    public const string KEY_CLASS = 'class';
    public const string KEY_HIDDEN = 'hidden';
    public const string KEY_HIDDEN_LIST = 'hiddenList';
    public const string KEY_HIDDEN_LOOKUP = 'hiddenLookup';
    public const string KEY_OWNER = 'owner';
    public const string KEY_MAX_LENGTH = 'maxLength';
    public const string KEY_UPLOAD_URL = 'uploadURL';
    public const string KEY_PLACEHOLDER = 'placeholder';
    public const string KEY_PATTERN = 'pattern';
    public const string KEY_REF_ID = 'refID';
    public const string KEY_READONLY = 'readonly';
    public const string KEY_HINT = 'hint';
    public const string KEY_REFRESH_ON = 'refreshOn';
    public const string KEY_REFRESH_REF = 'refreshRef';
    public const string KEY_REFRESH_PK = 'refreshPk';
    public const string KEY_REFRESH_ATTRIBUTE = 'refreshAttribute';

    /**
     * Value data types ({@see self::KEY_TYPE}).
     */
    public const string TYPE_PASSWORD = 'password';

    public const string TYPE_STRING = 'string';
    public const string TYPE_INT = 'int';

    public const string TYPE_CHECKBOX = 'checkbox';
    public const string TYPE_REF = 'ref';

    /**
     * UI control types ({@see self::KEY_CONTROL_TYPE}).
     */

    public const string CONTROL_DROPDOWN = 'dropdown';

    public const string CONTROL_TEXTAREA = 'textarea';
    public const string CONTROL_WYSIWYG = 'wysiwyg';

    protected string $id;

    protected string $title;

    protected string $type = self::TYPE_STRING;

    protected ?string $controlType = null;

    protected array $values = [];

    protected bool $required = false;

    protected bool $hasDefault = false;

    protected mixed $default = null;

    protected ?string $cssClass = null;

    protected bool $hidden = false;

    protected bool $hiddenList = false;

    protected bool $hiddenLookup = false;

    protected bool $owner = false;

    protected ?int $maxLength = null;

    protected ?string $uploadURL = null;

    protected ?string $placeholder = null;

    protected ?string $pattern = null;

    protected ?string $refID = null;

    protected bool $readonly = false;

    protected ?string $hint = null;

    /**
     * Attribute name that, when changed on the form, should trigger a backend
     * refresh of this field's value.
     */
    protected ?string $refreshOn = null;

    /**
     * Reference entity id used as the source when refreshing this field's value.
     */
    protected ?string $refreshRef = null;

    /**
     * Primary-key attribute on the form used to look up the refresh source record.
     */
    protected ?string $refreshPk = null;

    /**
     * Attribute name on the refresh source record whose value should be loaded
     * into this field.
     */
    protected ?string $refreshAttribute = null;

    protected function __construct(string $id, string $title)
    {
        $this->id = $id;
        $this->title = $title;
    }

    public static function make(string $id, string $title): static
    {
        return new static($id, $title);
    }

    public function type(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function string(): static
    {
        return $this->type(self::TYPE_STRING);
    }

    public function int(): static
    {
        return $this->type(self::TYPE_INT);
    }

    public function ref(string $refID): static
    {
        $this->type = self::TYPE_REF;
        $this->refID = $refID;

        return $this;
    }

    /**
     * Marks the field as a dropdown and sets its selectable options.
     *
     * @param array $values list of options, typically built with {@see self::option()}
     */
    public function dropdown(array $values): static
    {
        $this->controlType = self::CONTROL_DROPDOWN;
        $this->values = $values;

        return $this;
    }

    public function wysiwyg(): static
    {
        $this->controlType = self::CONTROL_WYSIWYG;

        return $this;
    }

    public function controlType(string $controlType): static
    {
        $this->controlType = $controlType;

        return $this;
    }

    public function values(array $values): static
    {
        $this->values = $values;

        return $this;
    }

    public function required(bool $required = true): static
    {
        $this->required = $required;

        return $this;
    }

    public function default(mixed $default): static
    {
        $this->hasDefault = true;
        $this->default = $default;

        return $this;
    }

    public function cssClass(string $class): static
    {
        $this->cssClass = $class;

        return $this;
    }

    public function hidden(bool $hidden = true): static
    {
        $this->hidden = $hidden;

        return $this;
    }

    public function hiddenList(bool $hiddenList = true): static
    {
        $this->hiddenList = $hiddenList;

        return $this;
    }

    public function hiddenLookup(bool $hiddenLookup = true): static
    {
        $this->hiddenLookup = $hiddenLookup;

        return $this;
    }

    public function owner(bool $owner = true): static
    {
        $this->owner = $owner;

        return $this;
    }

    public function maxLength(int $maxLength): static
    {
        $this->maxLength = $maxLength;

        return $this;
    }

    public function uploadURL(string $uploadURL): static
    {
        $this->uploadURL = $uploadURL;

        return $this;
    }

    public function placeholder(string $placeholder): static
    {
        $this->placeholder = $placeholder;

        return $this;
    }

    public function pattern(string $pattern): static
    {
        $this->pattern = $pattern;

        return $this;
    }

    public function readonly(bool $readonly = true): static
    {
        $this->readonly = $readonly;

        return $this;
    }

    public function hint(string $hint): static
    {
        $this->hint = $hint;

        return $this;
    }

    /**
     * Declares that this field's value should be refreshed from the backend
     * when the given form attribute changes.
     */
    public function refreshOn(string $attribute): static
    {
        $this->refreshOn = $attribute;

        return $this;
    }

    /**
     * Declares the reference entity used as the source when refreshing this
     * field's value from the backend.
     */
    public function refreshRef(string $ref): static
    {
        $this->refreshRef = $ref;

        return $this;
    }

    /**
     * Declares the form attribute that holds the primary key used to look up
     * the refresh source record.
     */
    public function refreshPk(string $pk): static
    {
        $this->refreshPk = $pk;

        return $this;
    }

    /**
     * Declares which attribute on the refresh source record should be loaded
     * into this field.
     */
    public function refreshAttribute(string $attribute): static
    {
        $this->refreshAttribute = $attribute;

        return $this;
    }

    /**
     * Builds a single dropdown option descriptor.
     */
    public static function option(mixed $id, string $label): array
    {
        return [
            self::KEY_ID => $id,
            self::KEY_LABEL => $label,
        ];
    }

    /**
     * Serializes the field to the associative array the front-end consumes.
     * Optional keys are emitted only when explicitly set to preserve the
     * previous handwritten output.
     */
    public function toArray(): array
    {
        $field = [
            self::KEY_ID => $this->id,
            self::KEY_TITLE => $this->title,
            self::KEY_TYPE => $this->type,
        ];

        if ($this->controlType !== null) {
            $field[self::KEY_CONTROL_TYPE] = $this->controlType;
        }
        if (!empty($this->values)) {
            $field[self::KEY_VALUES] = $this->values;
        }
        if ($this->required) {
            $field[self::KEY_REQUIRED] = $this->required;
        }
        if ($this->hasDefault) {
            $field[self::KEY_DEFAULT] = $this->default;
        }
        if ($this->cssClass !== null) {
            $field[self::KEY_CLASS] = $this->cssClass;
        }
        if ($this->hidden) {
            $field[self::KEY_HIDDEN] = $this->hidden;
        }
        if ($this->hiddenList) {
            $field[self::KEY_HIDDEN_LIST] = $this->hiddenList;
        }
        if ($this->hiddenLookup) {
            $field[self::KEY_HIDDEN_LOOKUP] = $this->hiddenLookup;
        }
        if ($this->owner) {
            $field[self::KEY_OWNER] = $this->owner;
        }
        if ($this->maxLength !== null) {
            $field[self::KEY_MAX_LENGTH] = $this->maxLength;
        }
        if ($this->uploadURL !== null) {
            $field[self::KEY_UPLOAD_URL] = $this->uploadURL;
        }
        if ($this->placeholder !== null) {
            $field[self::KEY_PLACEHOLDER] = $this->placeholder;
        }
        if ($this->pattern !== null) {
            $field[self::KEY_PATTERN] = $this->pattern;
        }
        if ($this->refID !== null) {
            $field[self::KEY_REF_ID] = $this->refID;
        }
        if ($this->readonly) {
            $field[self::KEY_READONLY] = $this->readonly;
        }
        if ($this->hint !== null) {
            $field[self::KEY_HINT] = $this->hint;
        }
        if (!empty($this->refreshOn)) {
            $field[self::KEY_REFRESH_ON] = $this->refreshOn;
        }
        if (!empty($this->refreshRef)) {
            $field[self::KEY_REFRESH_REF] = $this->refreshRef;
        }
        if (!empty($this->refreshPk)) {
            $field[self::KEY_REFRESH_PK] = $this->refreshPk;
        }
        if (!empty($this->refreshAttribute)) {
            $field[self::KEY_REFRESH_ATTRIBUTE] = $this->refreshAttribute;
        }

        return $field;
    }
}