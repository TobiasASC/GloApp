@foreach ($words as $word)
    <x-word-card
        :word="$word"
        :show-hint="$showHint && $loop->first && $words->count() > 1"
    />
@endforeach
