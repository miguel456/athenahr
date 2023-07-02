<div class="card" id="{{$id}}">

    <div class="card-header">

        <div class="card-title">
            <h3>{{$cardTitle}}</h3>
        </div>

        {{$cardHeader}}

    </div>

    <div class="card-body">

        {{$slot}}

    </div>


    <div class="card-footer {{$footerStyle}}">

        {{$cardFooter}}

    </div>

</div>
