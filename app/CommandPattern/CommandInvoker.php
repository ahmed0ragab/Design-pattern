<?php
// app/Domain/Shared/CommandInvoker.php
namespace App\CommandPattern;

class CommandInvoker
{

    private array $history = [];

    private array $redoStack = [];

    private int $limit;

    public function __construct(int $limit = 100)
    {
        $this->limit = $limit;
    }

    public function executeCommand(CommandInterface $command): bool
    {
        try {
            $ok = $command->execute();
        } catch (\Throwable $e) {
            return false;
        }

        if ($ok) {
            $this->history[] = $command;
            if (count($this->history) > $this->limit) {
                array_shift($this->history);
            }
            $this->redoStack = [];
        }
        return $ok;
    }

    public function undo(): bool
    {
        $last = array_pop($this->history);
        if (!$last) return false;
        if (!$last->canUndo()) return false;

        try {
            $ok = $last->undo();
        } catch (\Throwable $e) {
            return false;
        }

        if ($ok) {
            $this->redoStack[] = $last;
        }
        return $ok;
    }

    public function redo(): bool
    {
        $cmd = array_pop($this->redoStack);
        if (!$cmd) return false;

        try {
            $ok = $cmd->execute();
        } catch (\Throwable $e) {
            return false;
        }

        if ($ok) {
            $this->history[] = $cmd;
        }
        return $ok;
    }

    public function clearHistory(): void
    {
        $this->history = [];
        $this->redoStack = [];
    }
}
