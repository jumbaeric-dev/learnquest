<?php

namespace App\Filament\Resources\LessonActivities\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class LessonActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        $isPublishedType = fn(Get $get, string $type): bool =>
        $get('activity_type') === $type && (bool) $get('is_published');

        $isPublishedQuiz = fn(Get $get): bool => $isPublishedType($get, 'quiz');

        return $schema
            ->components([
                Section::make('Activity Information')
                    ->schema([
                        Select::make('lesson_id')
                            ->relationship('lesson', 'title')
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('title')
                            ->required()
                            ->maxLength(255),

                        Select::make('activity_type')
                            ->options([
                                'video' => 'Video',
                                'story' => 'Story',
                                'quiz' => 'Quiz',
                                'audio' => 'Audio (draft only — player not implemented)',
                                'drag_drop' => 'Drag & Drop (draft only — interaction not implemented)',
                                'drawing' => 'Drawing (draft only — canvas not implemented)',
                                'flashcard' => 'Flashcards (draft only — player not implemented)',
                                'ai_chat' => 'AI Guided Activity',
                                'coding_challenge' => 'Coding Challenge',
                                'project' => 'Project',
                            ])
                            ->helperText('Audio, drag-and-drop, drawing, and flashcard activities can be saved as drafts, but cannot be published until their learner experiences are implemented.')
                            ->live()
                            ->required(),

                        Select::make('skills')
                            ->relationship('skills', 'name')
                            ->multiple()
                            ->searchable()
                            ->preload(),
                    ])
                    ->columns(2),

                Section::make('Activity Content')
                    ->schema([
                        // VIDEO: an https link (YouTube, Vimeo, .mp4/.webm) plays in the learner page.
                        // The transcript is shown as read-along text and is required to publish.
                        Textarea::make('content.transcript')
                            ->label('Video script / transcript')
                            ->rows(8)
                            ->required(fn(Get $get): bool => $isPublishedType($get, 'video'))
                            ->minLength(fn(Get $get): ?int => $isPublishedType($get, 'video') ? 10 : null)
                            ->visible(fn(Get $get): bool => $get('activity_type') === 'video'),

                        TextInput::make('content.duration')
                            ->numeric()
                            ->minValue(0)
                            ->label('Duration (seconds)')
                            ->visible(fn(Get $get): bool => $get('activity_type') === 'video'),

                        // STORY
                        Textarea::make('content.story_text')
                            ->label('Story')
                            ->rows(8)
                            ->required(fn(Get $get): bool => $isPublishedType($get, 'story'))
                            ->minLength(fn(Get $get): ?int => $isPublishedType($get, 'story') ? 10 : null)
                            ->maxLength(10000)
                            ->visible(fn(Get $get): bool => $get('activity_type') === 'story'),

                        // QUIZ
                        Textarea::make('content.question')
                            ->label('Question')
                            ->rows(3)
                            ->maxLength(1000)
                            ->required($isPublishedQuiz)
                            ->visible(fn(Get $get): bool => $get('activity_type') === 'quiz'),

                        Repeater::make('content.options')
                            ->label('Answer Options')
                            ->schema([
                                TextInput::make('option')
                                    ->label('Option text')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true),
                            ])
                            ->required($isPublishedQuiz)
                            ->visible(fn(Get $get): bool => $get('activity_type') === 'quiz')
                            ->minItems(fn(Get $get): int => $isPublishedQuiz($get) ? 2 : 0)
                            ->maxItems(6)
                            ->addActionLabel('Add answer option'),

                        Select::make('content.answer')
                            ->label('Correct Answer')
                            ->placeholder('Choose the correct answer')
                            ->options(function (Get $get): array {
                                $state = $get('content.options');
                                $options = is_array($state) ? array_values($state) : [];
                                $choices = [];

                                foreach ($options as $index => $option) {
                                    $label = is_array($option)
                                        ? ($option['option'] ?? '')
                                        : $option;
                                    $label = is_string($label) ? trim($label) : '';
                                    $choices[$index] = $label !== '' ? $label : 'Option ' . ($index + 1);
                                }

                                return $choices;
                            })
                            ->required($isPublishedQuiz)
                            ->rules(fn(Get $get): array => $isPublishedQuiz($get)
                                ? ['integer', 'min:0', 'max:' . max(0, count(is_array($get('content.options')) ? $get('content.options') : []) - 1)]
                                : [])
                            ->native(false)
                            ->visible(fn(Get $get): bool => $get('activity_type') === 'quiz'),

                        // AI GUIDED ACTIVITY
                        Textarea::make('content.system_prompt')
                            ->label('AI System Prompt')
                            ->rows(4)
                            ->required(fn(Get $get): bool => $isPublishedType($get, 'ai_chat'))
                            ->minLength(fn(Get $get): ?int => $isPublishedType($get, 'ai_chat') ? 10 : null)
                            ->maxLength(3000)
                            ->visible(fn(Get $get): bool => $get('activity_type') === 'ai_chat'),

                        TextInput::make('content.goal')
                            ->label('Learning Goal')
                            ->required(fn(Get $get): bool => $isPublishedType($get, 'ai_chat'))
                            ->minLength(fn(Get $get): ?int => $isPublishedType($get, 'ai_chat') ? 10 : null)
                            ->maxLength(500)
                            ->visible(fn(Get $get): bool => $get('activity_type') === 'ai_chat'),

                        // CODING CHALLENGE
                        Textarea::make('content.challenge')
                            ->label('Coding Challenge')
                            ->rows(5)
                            ->required(fn(Get $get): bool => $isPublishedType($get, 'coding_challenge'))
                            ->minLength(fn(Get $get): ?int => $isPublishedType($get, 'coding_challenge') ? 10 : null)
                            ->maxLength(10000)
                            ->visible(fn(Get $get): bool => $get('activity_type') === 'coding_challenge'),

                        Select::make('content.difficulty')
                            ->options([
                                'easy' => 'Easy',
                                'medium' => 'Medium',
                                'hard' => 'Hard',
                            ])
                            ->visible(fn(Get $get): bool => $get('activity_type') === 'coding_challenge'),

                        // PROJECT
                        Textarea::make('content.project_description')
                            ->label('Project Instructions')
                            ->rows(6)
                            ->required(fn(Get $get): bool => $isPublishedType($get, 'project'))
                            ->minLength(fn(Get $get): ?int => $isPublishedType($get, 'project') ? 10 : null)
                            ->maxLength(10000)
                            ->visible(fn(Get $get): bool => $get('activity_type') === 'project'),
                    ])
                    ->columnSpanFull(),

                Section::make('French Translation')
                    ->description('Optional French learner-facing content. Leave a field empty to use its English version. The correct quiz answer remains managed in the main activity content.')
                    ->schema([
                        TextInput::make('translations.fr.title')->label('Activity title'),
                        Textarea::make('translations.fr.content.instructions')->label('Instructions')->rows(3),
                        Textarea::make('translations.fr.content.story_text')->label('Story')->rows(6),
                        Textarea::make('translations.fr.content.question')->label('Quiz question')->rows(3),
                        Repeater::make('translations.fr.content.options')
                            ->label('Translated answer options (same order as English)')
                            ->schema([
                                TextInput::make('option')->label('French option text')->required()->maxLength(255),
                            ])
                            ->addActionLabel('Add translated option')
                            ->maxItems(6),
                        Textarea::make('translations.fr.content.project_description')->label('Project instructions')->rows(5),
                        Textarea::make('translations.fr.content.challenge')->label('Coding challenge')->rows(5),
                        TextInput::make('translations.fr.content.goal')->label('Learning goal'),
                        Textarea::make('translations.fr.content.system_prompt')->label('AI system prompt')->rows(4),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Rewards & Publishing')
                    ->schema([
                        TextInput::make('position')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->default(1)
                            ->required(),

                        TextInput::make('xp_reward')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(5)
                            ->required(),

                        Toggle::make('is_published')
                            ->live()
                            ->default(false),
                    ])
                    ->columns(3),
            ]);
    }
}
