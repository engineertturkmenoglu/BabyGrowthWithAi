<?php

namespace App\Livewire\Admin;

use App\Models\SupportReplyTemplate;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ReplyTemplates extends Component
{
    public ?int $editingId = null;

    #[Validate('required|min:3|max:120')]
    public string $title = '';

    #[Validate('required|min:10|max:5000')]
    public string $body = '';

    public function startNew(): void
    {
        $this->editingId = null;
        $this->title = '';
        $this->body = '';
    }

    public function edit(int $id): void
    {
        $tpl = SupportReplyTemplate::find($id);
        if (! $tpl) return;
        $this->editingId = $tpl->id;
        $this->title = $tpl->title;
        $this->body = $tpl->body;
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

        $this->startNew();
    }

    public function delete(int $id): void
    {
        $tpl = SupportReplyTemplate::find($id);
        if ($tpl) {
            $tpl->delete();
            if ($this->editingId === $id) {
                $this->startNew();
            }
            session()->flash('admin_templates_success', 'Şablon silindi.');
        }
    }

    public function render()
    {
        return view('livewire.admin.reply-templates', [
            'templates' => SupportReplyTemplate::with('author')->orderBy('title')->get(),
        ]);
    }
}
