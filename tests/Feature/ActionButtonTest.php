<?php

namespace Tests\Feature;

use Tests\TestCase;

class ActionButtonTest extends TestCase
{
    public function test_action_buttons_render_consistent_icon_only_accessible_markup(): void
    {
        $view = $this->blade('<x-action-button action="view" href="/patients/12" label="View patient" />');
        $edit = $this->blade('<x-action-button action="edit" href="/patients/12/edit" label="Edit patient" />');
        $delete = $this->blade('<form method="POST" action="/patients/12">@csrf @method("DELETE") <x-action-button action="delete" type="submit" label="Delete patient" /></form>');

        $this->assertStringContainsString('href="/patients/12"', $view);
        $this->assertStringContainsString('aria-label="View patient"', $view);
        $this->assertStringContainsString('title="View patient"', $view);
        $this->assertStringContainsString('data-action-type="view"', $view);
        $this->assertStringContainsString('app-record-action--view', $view);

        $this->assertStringContainsString('href="/patients/12/edit"', $edit);
        $this->assertStringContainsString('data-action-type="edit"', $edit);

        $this->assertStringContainsString('type="submit"', $delete);
        $this->assertStringContainsString('name="_method" value="DELETE"', $delete);
        $this->assertStringContainsString('name="_token"', $delete);
        $this->assertStringContainsString('aria-label="Delete patient"', $delete);
        $this->assertStringContainsString('data-action-type="delete"', $delete);
    }

    public function test_permission_can_hide_an_action_button(): void
    {
        $html = $this->blade('<x-action-button action="delete" permission="manage-patients" label="Delete patient" />');

        $this->assertSame('', trim($html));
    }
}
