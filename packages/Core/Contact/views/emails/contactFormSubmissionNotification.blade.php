<div>
    Dear {{$admin->name}}, <br/>

    Mr/Miss {{$contact->name}} contacted you regarding <span style="font-weight: bold">'{{$contact->purpose}}'</span>.
</div>

<div>
    Contents of his message: <br>
    <blockquote>{{$contact->body}}</blockquote>
</div>
<div>Send Response to:
    <a href="mailto:{{$contact->email}}"><span style="font-weight: bold; font-style: italic">{{$contact->email}}</span></a>
</div>