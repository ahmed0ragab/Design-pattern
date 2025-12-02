<?php
// Abstract command class implemented with common functionality
//  including state backup and restorationa
namespace App\CommandPattern;

abstract class AbstractCommand implements CommandInterface
{
    protected array $backup = [];


    public function __construct() {}


    protected function backupState($state): void
    {
        $this->backup[] = $state;
    }

    public function canUndo(): bool
    {
        return !empty($this->backup);
    }


    abstract public function execute();
    abstract public function undo();
}
