<h4 class="border-top pt-3 my-3">Contesta el concurso correctamente y conviértete en uno de los ganadores</h4>
<form action="{{ route('trivias.answer', $trivia) }}" method="POST" role="form">
    <input type="hidden" name="_token" value="{{ csrf_token() }}">
        @foreach($trivia->questions as $question)
            <h6 class="mt-4 mb-3">{{ $question->present()->text }}</h6>
            @foreach($question->answers as $answer)
                <div class="form-group">
                    <div class="custom-control custom-radio">
                        <input type="radio" class="custom-control-input" id="answer_{{ $answer->id }}" name="questions[{{ $question->id }}]" value="{{ $answer->id }}">
                        <label class="custom-control-label font-weight-normal" for="answer_{{ $answer->id }}">{{ $answer->present()->text }}</label>
                    </div>
                </div>
            @endforeach
        @endforeach
    <button type="submit" class="btn btn-primary my-4">Enviar respuestas</button>
</form>

