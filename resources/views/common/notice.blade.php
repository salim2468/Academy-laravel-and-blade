@foreach ($notices as $notice)
  <div  class="w-100 bg-white p-2 d-flex border-bottom border-3" role="button" >
    <div class="flex-grow-1" onclick="onItemClicked({{$notice}})" data-bs-toggle="modal" data-bs-target="#noticeModal">
      <div class="d-flex justify-content-between">
        <h5 class="text-xl fw-medium d-flex align-item-center">
          <span class="material-symbols-outlined" style="font-size:12px; padding:6px;">
            fiber_manual_record
            </span>
          {{$notice->title}}
        </h5>
        <span class="text-s my-1 px-2 py-1 rounded-4 bg-light-secondary" >{{$notice->created_at}}</span>
        </div>
        <div class="overflow-hidden h-45p text-l text-justify" style="padding-left:25px;">{!! $notice->description !!}</div>
      </div>
      @if(Auth::user()->role == 'admin')
        <div style="" class="flex ps-2 border-start my-auto ms-2">
          <a href="{{route('admin.notice.edit',$notice->id)}}" class="icon">
            <span class="material-symbols-outlined">
              edit
            </span>
          </a>
          <form action="{{route('admin.notice.destroy',$notice->id)}}" method="POST">
            @csrf
            @method('delete')
              <button type="submit" class="icon-button" onsubmit="event.stopPropagation()">
              <span class="material-symbols-outlined">
                delete
              </span>
            </button>
          </form>
        </div>
      @endif
  </div>
@endforeach
<div class="pagination-container mt-4">
  {{ $notices->links() }}
</div>

<!-- Modal -->
<div class="modal fade" id="noticeModal" tabindex="-1" aria-labelledby="noticeModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="noticeModalLabel">Modal title</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <span class="text-s ps-3 pt-1" id="createdAt"></span>
      <div class="modal-body">
      </div>
      <div class="modal-footer">
      </div>
    </div>
  </div>
</div>

<script>
  function onItemClicked (data) {
      const modalTitle = document.querySelector('#noticeModalLabel');
      const modalBody = document.querySelector('.modal-body');
      const modalFotter = document.querySelector('.modal-footer');
      const createdAt = document.querySelector('#createdAt');
      modalTitle.innerText = data.title;
      const cdate = new Date(data.created_at);
      createdAt.innerText = cdate.getFullYear() + '-' + cdate.getMonth() + '-' + cdate.getDate();

      modalBody.innerHTML = data.description;
      if(data.image_path !== null ) {
        modalFotter.innerHtml = `<img src="${data.image_path}" />`
      }
  }
</script>
