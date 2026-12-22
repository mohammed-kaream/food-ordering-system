<?php
/** Screen of the "Browse Menu" use case: the restaurants and their menus. */
class MenuPage extends Page
{
    public function show(): void
    {
        $control = new MenuControl();
        $restaurant = $control->getRestaurant((int) $this->input('restaurant'));
        if ($restaurant === null) {
            $this->showRestaurants($control->getRestaurants());
        } else {
            $word = $this->input('search');
            $this->showMenu($restaurant, $control->getMenu($restaurant->id, $word), $word);
        }
    }

    private function showRestaurants(array $restaurants): void
    {
        $cards = '';
        foreach ($restaurants as $restaurant) {
            $cards .= '<a class="card" href="?page=menu&restaurant=' . $restaurant->id . '"><h2>'
                . $this->e($restaurant->name) . '</h2><p>' . $this->e($restaurant->description) . '</p><strong>View menu →</strong></a>';
        }
        $this->render('Choose a Restaurant', '<div class="grid">' . $cards . '</div>');
    }

    private function showMenu(Restaurant $restaurant, array $items, string $word): void
    {
        $cards = '';
        foreach ($items as $item) {
            $cards .= '<div class="card"><h2>' . $this->e($item->name) . '</h2><p>' . $this->e($item->description) . '</p>'
                . '<div class="row"><strong>' . $this->money($item->price) . '</strong>'
                . '<form method="post" action="?page=cart">' . $this->tokenField()
                . '<input type="hidden" name="action" value="add"><input type="hidden" name="item" value="' . $item->id . '">'
                . '<button>Add to cart</button></form></div></div>';
        }
        $this->render($restaurant->name, '
            <form class="search"><input type="hidden" name="page" value="menu">
                <input type="hidden" name="restaurant" value="' . $restaurant->id . '">
                <input name="search" aria-label="Search the menu" placeholder="Search the menu" value="' . $this->e($word) . '"><button>Search</button>
            </form>'
            . ($cards !== '' ? '<div class="grid">' . $cards . '</div>' : '<p>No items found.</p>'));
    }
}
