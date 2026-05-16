<?php

if (! defined('ABSPATH')) {
    exit;
}

function talentboard_add_roles()
{
    add_role('employer', __('Employer', 'talentboard-core'), [
        'read' => true,
        'upload_files' => true,
        'edit_posts' => true,
        'publish_posts' => false,
    ]);

    add_role('candidate', __('Candidate', 'talentboard-core'), [
        'read' => true,
        'upload_files' => true,
    ]);
}

