<?php

class TaskDTO {
    private $id;
    private $topicId;
    private $title;
    private $description;
    private $value;
    private $active_since;
    private $active_until;
    private $accept_delays;
    private $create_at;
    private $update_at;
    private $deleted_at;
    private $status;

    public function __construct(
        $id,
        $topicId,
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
        $this->topicId = $topicId;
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