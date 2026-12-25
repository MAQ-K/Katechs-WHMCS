<?php
/**
 * Stand-ins for the WHMCS objects and classes the templates call.
 * They return sample data so the real .tpl files can render without WHMCS.
 */

namespace WHMCS\View {
    class Asset
    {
        public static function fontCssInclude($file)
        {
            return '<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">';
        }
    }
}

namespace WHMCS\Utility\Environment {
    class WebHelper
    {
        public static function getBaseUrl()
        {
            return '';
        }
    }
}

namespace {

    /**
     * Generic object: properties and getters read from an array.
     * getFoo() / isFoo() / hasFoo() look up "foo"; unknown calls return null.
     */
    class PreviewMock implements ArrayAccess, IteratorAggregate, Countable
    {
        public $__data;

        public function __construct(array $data = [])
        {
            $this->__data = $data;
        }

        public function __get($name)
        {
            return $this->__data[$name] ?? null;
        }

        public function __isset($name)
        {
            return isset($this->__data[$name]);
        }

        public function __call($name, $args)
        {
            if (array_key_exists($name, $this->__data)) {
                $v = $this->__data[$name];
                return is_callable($v) ? $v(...$args) : $v;
            }
            foreach (['get', 'is', 'has'] as $prefix) {
                if (strpos($name, $prefix) === 0) {
                    $key = lcfirst(substr($name, strlen($prefix)));
                    if (array_key_exists($key, $this->__data)) {
                        return $this->__data[$key];
                    }
                    return $prefix === 'get' ? null : false;
                }
            }
            return null;
        }

        public function __toString(): string
        {
            return (string)($this->__data['__toString'] ?? '');
        }

        public function offsetExists($o): bool { return isset($this->__data[$o]); }
        public function offsetGet($o): mixed { return $this->__data[$o] ?? null; }
        public function offsetSet($o, $v): void { $this->__data[$o] = $v; }
        public function offsetUnset($o): void { unset($this->__data[$o]); }
        public function getIterator(): Iterator { return new ArrayIterator($this->__data['__items'] ?? []); }
        public function count(): int { return count($this->__data['__items'] ?? []); }
    }

    /** Money value, like WHMCS\View\Formatter\Price. */
    class PreviewPrice
    {
        public $value;
        public $cycle;

        public function __construct($value, $cycle = '')
        {
            $this->value = (float)$value;
            $this->cycle = $cycle;
        }

        public function toNumeric() { return number_format($this->value, 2, '.', ''); }
        public function toPrefixed() { return CURRENCY_PREFIX . number_format($this->value, 2); }
        public function toFull() { return CURRENCY_PREFIX . number_format($this->value, 2) . CURRENCY_SUFFIX; }
        public function toSuffixed() { return number_format($this->value, 2) . CURRENCY_SUFFIX; }
        public function toPrefixedString() { return $this->toPrefixed(); }
        public function toFullString() { return $this->toFull(); }
        public function price() { return $this; }
        public function format($fmt = '{PREFIX}{PRICE}{SUFFIX}')
        {
            return strtr($fmt, ['{PREFIX}' => CURRENCY_PREFIX, '{SUFFIX}' => CURRENCY_SUFFIX, '{PRICE}' => number_format($this->value, 2)]);
        }
        public function getValue() { return $this->value; }
        public function isZero() { return $this->value == 0; }
        public function __toString(): string { return $this->toFull(); }
    }

    /** Menu item, like WHMCS\View\Menu\Item (navbars and sidebars). */
    class PreviewMenuItem implements \IteratorAggregate, \Countable
    {
        public $name;
        public $label;
        public $uri;
        public $icon;
        public $badge;
        public $order;
        public $children = [];
        public $attributes = [];
        public $extras = [];
        public $bodyHtml = '';
        public $footerHtml = '';
        public $current = false;
        public $disabled = false;
        public $childrenAttributes = [];

        public function __construct($name, array $o = [])
        {
            $this->name = $name;
            $this->label = $o['label'] ?? $name;
            $this->uri = $o['uri'] ?? '';
            $this->icon = $o['icon'] ?? '';
            $this->badge = $o['badge'] ?? '';
            $this->order = $o['order'] ?? 0;
            $this->attributes = $o['attributes'] ?? [];
            $this->extras = $o['extras'] ?? [];
            $this->bodyHtml = $o['bodyHtml'] ?? '';
            $this->footerHtml = $o['footerHtml'] ?? '';
            $this->current = $o['current'] ?? false;
            $this->disabled = $o['disabled'] ?? false;
            $this->childrenAttributes = $o['childrenAttributes'] ?? [];
            foreach ($o['children'] ?? [] as $childName => $child) {
                $this->children[$childName] = $child instanceof self ? $child : new self($childName, $child);
            }
        }

        public function getName() { return $this->name; }
        public function getLabel() { return $this->label; }
        public function getUri() { return $this->uri; }
        public function hasIcon() { return $this->icon !== ''; }
        public function getIcon() { return $this->icon; }
        public function hasBadge() { return $this->badge !== ''; }
        public function getBadge() { return $this->badge; }
        public function getOrder() { return $this->order; }
        public function hasChildren() { return count($this->children) > 0; }
        public function getChildren() { return $this->children; }
        public function getIterator(): \Iterator { return new \ArrayIterator($this->children); }
        public function count(): int { return count($this->children); }
        public function getChild($name) { return $this->children[$name] ?? null; }
        public function removeChild($name) { unset($this->children[$name]); return $this; }
        public function getClass() { return $this->attributes['class'] ?? ''; }
        public function getAttribute($k) { return $this->attributes[$k] ?? ''; }
        public function getChildrenAttribute($k) { return $this->childrenAttributes[$k] ?? ''; }
        public function getExtra($k) { return $this->extras[$k] ?? ''; }
        public function hasBodyHtml() { return $this->bodyHtml !== ''; }
        public function getBodyHtml() { return $this->bodyHtml; }
        public function hasFooterHtml() { return $this->footerHtml !== ''; }
        public function getFooterHtml() { return $this->footerHtml; }
        public function isCurrent() { return $this->current; }
        public function isDisabled() { return $this->disabled; }
        public function getId() { return preg_replace('/[^A-Za-z0-9_-]/', '_', $this->name); }
    }

    /** Captcha object: the preview shows no captcha. */
    class PreviewCaptcha
    {
        public function isEnabled() { return false; }
        public function isEnabledForForm($form = '') { return false; }
        public function getMarkup() { return ''; }
        public function getPageJs() { return ''; }
        public function getButtonClass($form = '') { return ''; }
        public function __toString(): string { return ''; }
    }
}

namespace {
    if (!function_exists('get_flash_message')) {
        function get_flash_message() { return ''; }
    }
    /** WHMCS passes a Carbon instance as $carbon. */
    class PreviewCarbon
    {
        public function createFromTimestamp($ts) { return (new \DateTime())->setTimestamp((int) $ts); }
        public function now() { return new \DateTime(); }
        public function translatePassedToFormat($ts, $fmt) { return date($fmt, (int) $ts); }
    }
}
