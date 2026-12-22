<?php

namespace App\Livewire\Dashboard\Admin;

use App\Enums\MessageOwner;
use App\Enums\QuestionStatus;
use App\Models\Message;
use App\Models\Question;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class QuestionsReview extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = '';

    public ?int $selectedQuestionId = null;

    // فرم ارسال پیام جدید یا پاسخ به پیام دیگر
    public string $messageBody = '';
    public ?int $replyToMessageId = null;

    // فرم ویرایش پیام موجود
    public ?int $editingMessageId = null;
    public string $editingMessageBody = '';

    // تغییر وضعیت سوال
    public string $newQuestionStatus = '';

    public function mount(): void
    {
        $this->authorize('viewAny', Question::class);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function selectQuestion(int $questionId): void
    {
        $question = Question::findOrFail($questionId);
        $this->authorize('view', $question);

        $this->selectedQuestionId = $question->id;
        $this->newQuestionStatus = $question->status instanceof \BackedEnum
            ? (string) $question->status->value
            : (string) $question->status;

        $this->reset(['messageBody', 'replyToMessageId', 'editingMessageId', 'editingMessageBody']);
        $this->resetValidation();
    }

    public function setReplyTo(?int $messageId): void
    {
        $this->replyToMessageId = $messageId;
    }

    public function sendMessage(): void
    {
        if (! $this->selectedQuestionId) {
            return;
        }

        $question = Question::findOrFail($this->selectedQuestionId);
        $user = auth()->user();

        $this->authorize('create', [Message::class, $question]);

        $validated = $this->validate([
            'messageBody' => ['required', 'string', 'min:1', 'max:5000'],
            'replyToMessageId' => ['nullable', 'integer', 'exists:messages,id'],
        ]);

        // تعیین owner بر اساس نقش کاربر جاری
        $owner = $user->isAdmin() || $user->isLawyer() ? MessageOwner::LAWYER : MessageOwner::USER;

        DB::transaction(function () use ($question, $user, $validated, $owner) {
            Message::create([
                'question_id' => $question->id,
                'parent_id' => $validated['replyToMessageId'] ?? null,
                'writer_id' => $user->id,
                'user_id' => $question->user_id,
                'owner' => $owner,
                'body' => $validated['messageBody'],
            ]);

            // اگر وضعیت answered در QuestionStatus وجود داشته باشد، می‌توان پس از پاسخ به‌روزرسانی کرد
            if (defined(QuestionStatus::class . '::ANSWERED')) {
                $question->update([
                    'status' => QuestionStatus::ANSWERED,
                ]);
                $this->newQuestionStatus = QuestionStatus::ANSWERED->value;
            }
        });

        $this->reset(['messageBody', 'replyToMessageId']);
        session()->flash('message', 'پاسخ با موفقیت ثبت شد.');
    }

    public function startEditMessage(int $messageId): void
    {
        $message = Message::with('question')->findOrFail($messageId);
        $this->authorize('update', $message);

        $this->editingMessageId = $message->id;
        $this->editingMessageBody = $message->body;
        $this->resetValidation();
    }

    public function updateMessage(): void
    {
        if (! $this->editingMessageId) {
            return;
        }

        $message = Message::with('question')->findOrFail($this->editingMessageId);
        $this->authorize('update', $message);

        $validated = $this->validate([
            'editingMessageBody' => ['required', 'string', 'min:1', 'max:5000'],
        ]);

        $message->update([
            'body' => $validated['editingMessageBody'],
        ]);

        $this->reset(['editingMessageId', 'editingMessageBody']);
        session()->flash('message', 'پیام با موفقیت ویرایش شد.');
    }

    public function cancelEditMessage(): void
    {
        $this->reset(['editingMessageId', 'editingMessageBody']);
    }

    public function deleteMessage(int $messageId): void
    {
        $message = Message::with('question')->findOrFail($messageId);
        $this->authorize('delete', $message);

        $message->delete();

        if ($this->editingMessageId === $messageId) {
            $this->cancelEditMessage();
        }

        session()->flash('message', 'پیام حذف شد.');
    }

    public function updateQuestionStatus(): void
    {
        if (! $this->selectedQuestionId) {
            return;
        }

        $question = Question::findOrFail($this->selectedQuestionId);

        // طبق QuestionPolicy، فقط SuperAdmin اجازه update روی Question دارد (مگر اینکه پالیسی را تغییر دهید)
        if (! auth()->user()->isSuperAdmin()) {
            abort(403);
        }

        $this->validate([
            'newQuestionStatus' => ['required', 'string'],
        ]);

        $question->update([
            'status' => $this->newQuestionStatus,
        ]);

        session()->flash('message', 'وضعیت سوال بروزرسانی شد.');
    }

    public function render()
    {
        $questions = Question::query()
            ->with(['user'])
            ->withCount('messages')
            ->when($this->search !== '', function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%' . $this->search . '%')
                        ->orWhereHas('user', function ($uq) {
                            $uq->where('name', 'like', '%' . $this->search . '%')
                                ->orWhere('phone', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->when($this->statusFilter !== '', function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->latest()
            ->paginate(10);

        $selectedQuestion = null;
        if ($this->selectedQuestionId) {
            $selectedQuestion = Question::with([
                'user',
                'messages' => function ($query) {
                    $query->with(['writer', 'parent.writer'])->oldest();
                },
            ])->find($this->selectedQuestionId);
        }

        return view('livewire.dashboard.admin.questions-review', [
            'questions' => $questions,
            'selectedQuestion' => $selectedQuestion,
            'statuses' => QuestionStatus::cases(),
        ]);
    }
    public function closeQuestion(): void
    {
        $this->reset('selectedQuestionId', 'replyToMessageId', 'editingMessageId', 'editingMessageBody', 'messageBody');
        $this->resetValidation();
    }
}
