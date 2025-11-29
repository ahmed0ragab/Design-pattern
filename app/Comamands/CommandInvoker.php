<?php

namespace App\Commands;
use App\Commands\Command;

class CommandInvoker {
    private array $history = [];
    private array $redo = [];

    public function executeCommand(Command $cmd): void {
        $cmd->execute();
        $this->history[] = $cmd;
        $this->redo = [];
    }

    public function undo(): void {
        if (empty($this->history)) return;
        $last = array_pop($this->history);
        $last->undo();
        $this->redo[] = $last;
    }

    public function redo(): void {
        if (empty($this->redo)) return;
        $cmd = array_pop($this->redo);
        $cmd->execute();
        $this->history[] = $cmd;
    }
}
