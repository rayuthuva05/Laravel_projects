<?php

use Livewire\Component;

new class extends Component
{
    public $count = 0;
 
    public function increment()
    {
        $this->count++;
    }

};
?>

<div>
    <button wire:click="increment" style="background-color: blue; margin: 10px">+</button>
    <h1>{{ $count }}</h1>
</div>