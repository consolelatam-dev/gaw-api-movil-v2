<?php

namespace App;

class TaskDTO {
    public $id;
    public $topic_id;
    public $title;
    public $description;
    public $value;
    public $active_since;
    public $active_until;
    public $accept_delays;
    public $create_at;
    public $update_at;
    public $deleted_at;
    public $status;

    public function __construct(
        $id,
        $topic_id,
        $title,
        $description,
        $value,
        $active_since,
        $active_until,
        $accept_delays,
        $create_at,
        $update_at,
        $deleted_at,
        $status
    ) {
        $this->id = $id;
        $this->topic_id = $topic_id;
        $this->title = $title;
        $this->description = $description;
        $this->value = $value;
        $this->active_since = $active_since;
        $this->active_until = $active_until;
        $this->accept_delays = $accept_delays;
        $this->create_at = $create_at;
        $this->update_at = $update_at;
        $this->deleted_at = $deleted_at;
        $this->status = $status;
    }
}