<?php
// Command Structure
// Base command interface created with execute, undo, and canUndo methods


namespace App\CommandPattern;

interface CommandInterface
{
    public function execute();

    public function undo();

    public function canUndo();
}
