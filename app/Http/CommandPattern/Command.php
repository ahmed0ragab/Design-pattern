<?php
              namespace App\Http\CommandPattern;
            //   Base command interface created with execute, undo, and canUndo methods
            // Command interface enforces consistent method signatures across all implementations

interface Command {
    public function undo();
    
    public function redo();

    public function canUndo();
}