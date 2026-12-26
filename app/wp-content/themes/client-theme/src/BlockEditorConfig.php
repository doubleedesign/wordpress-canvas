<?php
namespace Doubleedesign\ClientName;

class BlockEditorConfig {

    public function __construct() {
        add_filter('comet_allowed_blocks', [$this, 'filter_allowed_blocks'], 11);
    }

    public function filter_allowed_blocks($blocks): array {
        return $blocks;
    }
}
