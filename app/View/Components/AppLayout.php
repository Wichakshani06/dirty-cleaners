<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        // 💡 උඹේ layouts/app.blade.php එක load කරන්න කියලා මේ කියන්නේ:
        return view('layouts.app'); 
    }
}