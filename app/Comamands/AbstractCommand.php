<?php

namespace App\Commands;
use App\Commands\Command;

abstract class AbstractCommand implements Command {
    protected array $backup = [];
    protected function setBackup(array $snapshot): void { $this->backup = $snapshot; }
    public function undo(): void {
        if (empty($this->backup)) return;
        $this->restoreFromBackup();
    }
    abstract protected function restoreFromBackup(): void;
}
