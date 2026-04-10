<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class DashboardCard extends Component
{
    public $title;
    public $icon;
    public $value;
    public $cardBg;
    public $currency;

    public function __construct($title, $icon, $value, $cardBg ,$currency = null)
    {
        $this->title = $title;
        $this->icon = $icon;
        $this->value = $value;
        $this->cardBg = $cardBg;
        $this->currency = $currency;
    }

    public function render()
    {
        return view('components.dashboard-card');
    }
}
