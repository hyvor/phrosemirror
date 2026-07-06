<?php

namespace Hyvor\Phrosemirror\Util;

use DeepCopy\Filter\KeepFilter;
use DeepCopy\Matcher\PropertyTypeMatcher;
use Hyvor\Phrosemirror\Types\AttrsType;
use Hyvor\Phrosemirror\Types\MarkType;
use Hyvor\Phrosemirror\Types\NodeType;

class DeepCopy
{

    /**
     * @template T of object
     * @param T $obj
     * @return T
     */
    public static function copy(object $obj) : object
    {
        $copier = new \DeepCopy\DeepCopy();

        $copier->addFilter(new KeepFilter(), new PropertyTypeMatcher(NodeType::class));
        $copier->addFilter(new KeepFilter(), new PropertyTypeMatcher(MarkType::class));

        return $copier->copy($obj); // @phpstan-ignore-line
    }

}
