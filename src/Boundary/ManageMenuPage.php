<?php
/** Screen of the "Manage Menu" use case: add, edit and hide menu items. */
class ManageMenuPage extends Page
{
    public function show(): void
    {
        $this->requireRole(User::STAFF);
        $control = new MenuManagementControl();
        $errors = [];

        if ($this->isSubmitted()) {
            $errors = $control->saveItem(
                $this->user, (int) $this->input('id'), $this->input('name'), $this->input('description'),
                $this->input('price'), $this->input('available') === '1'
            );
            if ($errors === []) {
                $this->redirect('manage-menu', 'The menu item was saved.');
            }
        }

        $rows = '';
        foreach ($control->getItems($this->user) as $item) {
            $rows .= '<tr><td>' . $this->e($item->name) . '</td><td>' . $this->money($item->price) . '</td><td>'
                . ($item->available ? 'Available' : 'Hidden') . '</td><td><a href="?page=manage-menu&id=' . $item->id . '">Edit</a></td></tr>';
        }
        $edited = $control->getItem($this->user, (int) $this->input('id')) ?? new MenuItem();
        $this->render('Manage Menu', $this->errorList($errors) . $this->itemForm($edited)
            . '<div class="card"><table><tr><th>Item</th><th>Price</th><th>Status</th><th></th></tr>' . $rows . '</table></div>');
    }

    private function itemForm(MenuItem $item): string
    {
        return '<form method="post" action="?page=manage-menu" class="card">' . $this->tokenField() . '
            <h2>' . ($item->id === null ? 'Add new item' : 'Edit item') . '</h2>
            <input type="hidden" name="id" value="' . (int) $item->id . '">
            <label>Name <input name="name" value="' . $this->e($item->name) . '" required></label>
            <label>Description <input name="description" value="' . $this->e($item->description) . '"></label>
            <label>Price <input type="number" step="0.01" min="0.01" max="1000" name="price" value="' . ($item->price ?: '') . '" required></label>
            <label class="choice"><input type="checkbox" name="available" value="1"' . ($item->available ? ' checked' : '') . '> Available to customers</label>
            <button>Save item</button></form>';
    }
}
