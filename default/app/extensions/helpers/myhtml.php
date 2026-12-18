<?php

class MyHtml
{
    protected static function attrsdefaut($attrs, $defaults)
    {
        if (is_string($attrs)) {
            $attrs = trim($attrs) === '' ? [] : ['class' => $attrs];
        } elseif (!is_array($attrs)) {
            $attrs = [];
        }

        foreach ($defaults as $k => $v) {
            if (isset($attrs[$k])) {
                if (strpos((string) $attrs[$k], (string) $v) === false) {
                    $attrs[$k] .= ' ' . $v;
                }
            } else {
                $attrs[$k] = $v;
            }
        }

        return $attrs;
    }

    public static function img($src, $alt = '', $attrs = [])
    {
        $attrs = self::attrsdefaut($attrs, []);
        $attrs = Tag::getAttrs($attrs);
        return '<img src="' . PUBLIC_PATH . "storage/{$src}\" alt=\"{$alt}\" {$attrs}/>";
    }

    public static function enlace($action, $text, $attrs = [])
    {
        $attrs = self::attrsdefaut($attrs, []);
        $attrs = Tag::getAttrs($attrs);
        return Html::link($action, $text, $attrs);
    }
}