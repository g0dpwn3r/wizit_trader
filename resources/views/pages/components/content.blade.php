<div id='content'>
  @if(!empty($content))
    @foreach($content as $c)
      {!! $c !!}
    @endforeach
  @else
    <h3>content not found !</h3>
  @endif
</div>
