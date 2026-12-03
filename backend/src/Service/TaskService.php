<?php

namespace App\Service;

use App\Exception\TaskNotFoundException;
use App\Repository\TaskRepository;
use App\Validation\StringValidator;
use InvalidArgumentException;

class TaskService
{
    private TaskRepository $task_repository;
    private StringValidator $string_validator;

    public function __construct(TaskRepository $task_repository, StringValidator $string_validator)
    {
        $this->task_repository = $task_repository;
        $this->string_validator = $string_validator;
    }

    public function createTask(int $user_id, array $data): int
    {
        $this->assertHasAValidTitle($data);

        $this->assertHasAValidDescription($data);

        return $this->task_repository->create($user_id, $data);
    }

    public function listTasks(int $user_id): array
    {
        return $this->task_repository->findAll($user_id);
    }

    public function getTask(int $task_id, int $user_id): array
    {
        $task = $this->task_repository->findById($task_id, $user_id);

        if ($task === null) {
            throw new TaskNotFoundException("The task with id $task_id does not exist");
        }

        return $task;
    }

    public function updateTask(int $task_id, int $user_id, array $data): void
    {

        if ($this->task_repository->findById($task_id, $user_id) === null) {
            throw new TaskNotFoundException("The task with id $task_id does not exist");
        }

        $this->assertHasAValidTitle($data);

        $this->assertHasAValidDescription($data);

        $this->task_repository->update($task_id, $user_id,  $data);
    }

    public function deleteTask(int $task_id, int $user_id): void
    {
        if ($this->task_repository->delete($task_id, $user_id) === false) {
            throw new TaskNotFoundException("The task with id $task_id does not exist");
        }
    }

    private function assertHasAValidTitle(array $data): void
    {
        if (!isset($data['title'])) {
            throw new InvalidArgumentException("You can't have a task with an empty title");
        }

        $this->string_validator->assertIsString(
            $data['title'], 
            "Task title is of the wrong type"
        );

        $this->string_validator->assertNotBlank(
            $data['title'], 
            "You can't have a task with an empty title"
        );
        
        // The limit is based on the maximum value in the database that a VARCHAR can hold
        $max_char_title = 255;
        $this->string_validator->assertMaxLength(
            $data['title'], 
            $max_char_title, 
            "The task title can't be more than {$max_char_title} characters long"
        );        
    }
    
    private function assertHasAValidDescription(array $data): void
    {
        if (!isset($data['description'])) {
            return;
        }

        $this->string_validator->assertIsString(
            $data['description'], 
            "Task description is of the wrong type"
        );       
        
        // The limit is based on the maximum value in the database that a TEXT can hold
        $max_char_description = 15000;
        $this->string_validator->assertMaxLength(
            $data['description'], 
            $max_char_description, 
            "The task description can't be more than {$max_char_description} characters long"
        ); 
    }
}
