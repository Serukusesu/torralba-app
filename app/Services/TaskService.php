<?php

namespace App\Services;

class TaskService
{
    /**
     * Store all tasks
     */
    private array $tasks = [];

    /**
     * Add a new task
     */
    public function add(string $name): string
    {
        $this->tasks[] = $name;

        return $name; // same behavior as before
    }

    /**
     * Get all tasks
     */
    public function getAllTasks(): array
    {
        return $this->tasks;
    }
}