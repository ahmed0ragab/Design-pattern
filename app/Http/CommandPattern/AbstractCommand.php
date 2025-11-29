<?php

use App\Http\CommandPattern\Command;
use SebastianBergmann\CodeUnit\FunctionUnit;

    // Abstract command class implemented with common functionality including state backup and restorationa
       abstract class AbstractCommand implements Command{
            //  state backup
            public $state;
        public function getStateBackup($state){
                    $this->state = $state;
        }

            // restoration => redo or can redo

            public abstract function undo();
            public abstract function redo();
            public  function canUndo(){

            }

       }


// abstract class
