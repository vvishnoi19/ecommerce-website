<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <style>
        .toggle-wrapper{
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }
        #statusToggle{
            transform: scale(4);
            cursor: pointer;    
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    @php $checked = $currentStatus ? 'checked' : ''; @endphp 
    <div class="toggle-wrapper">
        <input type="checkbox" data-toggle="toggle" id="statusToggle" {{ $checked }} >
    </div>
    <div class="modal" id="toggleStatusModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Status Update</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                @if($currentStatus == 1)
                    <div class="modal-body" id="modal-body-01">
                        <p>Well the status is <span class="text-success fw-bold">Active</span></p>
                    </div>
                @else
                    <div class="modal-body" id="modal-body-02">
                        <p>Well the status is <span class="text-danger fw-bold">InActive</span></p>
                    </div>
                @endif
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Ok</button>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>

<script>
    $('#statusToggle').change(function(){
        let status = $(this).prop('checked') ? 1 : 0;
        console.log("AAAAA");
        $.ajax({
            url: '/update-status',
            type: 'POST',
            data:{
                _token: '{{ csrf_token() }}',
                status: status
            },
            success:function(response){
                $('#toggleStatusModal').modal({
                    backdrop:false,
                    keyboard:false
                }).modal('show');
            }
        })
    })

</script>
</div>
</body>
</html>