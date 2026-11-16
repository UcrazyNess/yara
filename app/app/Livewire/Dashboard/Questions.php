<?php

namespace App\Livewire\Dashboard;

use App\Enums\MessageOwner;
use App\Enums\QuestionStatus;
use App\Enums\QuestionType;
use App\Enums\UserRole;
use App\Models\Question;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class Questions extends Component
{
    use WithPagination;

    public string $mode = 'index';

    public string $title = '';
    public string $body = '';
    public string $type = 'normal';

    #[Locked]
    public ?int $questionId = null;

    #[Locked]
    public ?int $replyToId = null;

    public function mount(): void
    {
        abort_unless(Auth::check(), 403);
        abort_unless(Auth::user()->role === UserRole::USER, 403);
    }

    private function question(): Question
    {
        return Question::query()
            ->where('user_id', Auth::id())
            ->findOrFail($this->questionId);
    }

    public function setMode(string $mode): void
    {
        abort_unless(
            in_array($mode, ['index', 'create', 'show'], true),
            404
        );

        if ($mode === 'show' && !$this->questionId) {
            abort(404);
        }

        $this->mode = $mode;
        $this->resetValidation();

        if ($mode !== 'show') {
            $this->questionId = null;
            $this->replyToId = null;
        }

        if ($mode === 'create') {
            $this->reset(['title', 'body', 'type']);
        }
    }

    public function openQuestion(int $id): void
    {
        $question = Question::query()
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        $this->questionId = $question->id;
        $this->replyToId = null;
        $this->mode = 'show';
    }

    public function createQuestion(): void
    {
        $validated = $this->validate([
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'body' => ['required', 'string', 'min:10', 'max:5000'],
            'type' => ['required', 'in:normal,force'],
        ]);

        $question = DB::transaction(function () use ($validated) {
            $question = Question::create([
                'user_id' => Auth::id(),
                'title' => $validated['title'],
                'status' => QuestionStatus::WAITING,
                'type' => QuestionType::from($validated['type']),
            ]);

            $question->messages()->create([
                'body' => $validated['body'],
                'owner' => MessageOwner::USER,
                'writer_id' => Auth::id(),
                'parent_id' => null,
            ]);

            return $question;
        });

        $this->reset(['title', 'body', 'type']);

        $this->questionId = $question->id;
        $this->mode = 'show';

        session()->flash('success', 'سؤال شما با موفقیت ثبت شد.');
    }

    public function replyTo(int $messageId): void
    {
        $this->question()
            ->messages()
            ->whereNull('parent_id')
            ->findOrFail($messageId);

        $this->replyToId = $messageId;
    }

    public function cancelReply(): void
    {
        $this->replyToId = null;
    }

    public function sendMessage(): void
    {
        $validated = $this->validate([
            'body' => ['required', 'string', 'min:1', 'max:5000'],
        ]);

        $question = $this->question();

        if ($this->replyToId !== null) {
            $question->messages()
                ->whereNull('parent_id')
                ->findOrFail($this->replyToId);
        }

        DB::transaction(function () use ($question, $validated) {
            $question->messages()->create([
                'body' => $validated['body'],
                'owner' => MessageOwner::USER,
                'writer_id' => Auth::id(),
                'parent_id' => $this->replyToId,
            ]);

            $question->update([
                'status' => QuestionStatus::WAITING,
            ]);
        });

        $this->reset(['body', 'replyToId']);

        session()->flash('success', 'پیام شما ارسال شد.');
    }

    public function render()
    {
        $questions = Question::query()
            ->where('user_id', Auth::id())
            ->withCount('messages')
            ->latest()
            ->paginate(10);

        $question = null;

        if ($this->mode === 'show' && $this->questionId) {
            $question = $this->question()->load([
                'rootMessages.writer',
                'rootMessages.replies.writer',
            ]);
        }

        return view('livewire.dashboard.questions', [
            'questions' => $questions,
            'question' => $question,
        ]);
    }
}
