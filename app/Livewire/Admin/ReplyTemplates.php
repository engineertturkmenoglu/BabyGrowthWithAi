<?php

namespace App\Livewire\Admin;

use App\Models\SupportReplyTemplate;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ReplyTemplates extends Component
{
    public bool $showFormModal = false;
    public bool $showConfirmDelete = false;

    public ?int $editingId = null;
    public ?int $deletingId = null;

    #[Validate('required|min:3|max:120')]
    public string $title = '';

    #[Validate('required|min:10|max:5000')]
    public string $body = '';

    public function startNew(): void
    {
        $this->resetValidation();
        $this->editingId = null;
        $this->title = '';
        $this->body = '';
        $this->showFormModal = true;
    }

    public function edit(int $id): void
    {
        $tpl = SupportReplyTemplate::find($id);
        if (! $tpl) return;

        $this->resetValidation();
        $this->editingId = $tpl->id;
        $this->title = $tpl->title;
        $this->body = $tpl->body;
        $this->showFormModal = true;
    }

    public function save(): void
    {
        $this->validate();

        if ($this->editingId) {
            SupportReplyTemplate::findOrFail($this->editingId)->update([
                'title' => $this->title,
                'body'  => $this->body,
            ]);
            session()->flash('admin_templates_success', 'Şablon güncellendi.');
        } else {
            SupportReplyTemplate::create([
                'user_id' => auth()->id(),
                'title'   => $this->title,
                'body'    => $this->body,
            ]);
            session()->flash('admin_templates_success', 'Şablon oluşturuldu.');
        }

        $this->showFormModal = false;
        $this->reset(['editingId', 'title', 'body']);
    }

    public function askDelete(int $id): void
    {
        $this->deletingId = $id;
        $this->showConfirmDelete = true;
    }

    public function confirmDelete(): void
    {
        if (! $this->deletingId) return;

        $tpl = SupportReplyTemplate::find($this->deletingId);
        if ($tpl) {
            $tpl->delete();
            session()->flash('admin_templates_success', 'Şablon silindi.');
        }

        $this->showConfirmDelete = false;
        $this->deletingId = null;
    }

    public function render()
    {
        return view('livewire.admin.reply-templates', [
            'templates' => SupportReplyTemplate::with('author')->orderBy('title')->get(),
        ]);
    }
}
