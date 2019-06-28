<form action="{{ route('contests.answers', $contest) }}" method="POST" class="contest form-radio">
    {{ csrf_field() }}
    @foreach($contest->questions as $question)
        <div class="contest-container mt-4">
            <p class="text-dark">{{ $question->text }}</p>
            <ul class="list-unstyled mb-1">
                @foreach($question->answers as $answer)
                    <li>
                        <label class="control-label">
                            <input type="radio" name="questions[{{ $question->id }}]" value="{{ $answer->id }}">
                            <div class="check"></div>
                            <span>{{ $answer->text }}</span>
                        </label>
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach

    <div class="mt-4">
        <button class="btn btn-primary btn-rounded btn-sm mt-2">Enviar respuestas</button>
    </div>
</form>
