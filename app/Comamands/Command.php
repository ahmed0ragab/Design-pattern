<?php

namespace App\Commands;
interface Command {
    public function execute(): void;
    public function undo(): void;
}

