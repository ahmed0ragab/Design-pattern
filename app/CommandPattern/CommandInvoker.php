<?php
// CommandInvoker class created to execute commands without coupling to concrete command types
// Invoker maintains command history stack with executed commands
// Invoker provides executeCommand method that runs command and adds to history if successful
// Invoker provides undo method that retrieves last command from history and reverses it
// Invoker provides redo method that re-executes previously undone commands
// Invoker supports clearing command history when needed

namespace App\CommandPattern;

class CommandInvoker
{

    private array $history = [];

    private array $redoStack = [];

    private int $limit;

    public function __construct(int $limit = 50)
    {
        $this->limit = $limit;
    }

    public function executeCommand(CommandInterface $command)
    {

        $excutedCommand = $command->execute();


        if ($excutedCommand) {
            $this->history[] = $command;
            if (count($this->history) > $this->limit) {
                array_shift($this->history);
            }
            $this->redoStack = [];
        }
    }

    public function undo()
    {
        $last = array_pop($this->history);



        $done = $last->undo();

        if ($done) {
            $this->redoStack[] = $last;
        }
    }

    public function redo()
    {
        $cmd = array_pop($this->redoStack);

        $ok = $cmd->execute();

        if ($ok) {
            $this->history[] = $cmd;
        }
    }
}
