<style>
.progress-bar {
  border: 1px solid black;
  height: 15px;
  background: lightcyan;
  border-radius: 10px;
}
.progress-bar span {
  font-size: 10px;
  background: lightskyblue;
  width: 70%;
  font-weight: bold
}
.c-detail-link {
  display:inline-flex;
  align-items: center;
  padding: 4px 10px;
  border-radius: 4px; 
  margin-top: 8px;
  border: 1px solid black;
}
.c-detail-link:hover {
  background: black;
  color: beige;
}
a {
    text-decoration: none;
    color: black;
}
</style>
<div class="my-5">
  <h5 class="page-block_title title-border">Attendance Section</h5>
  <div class="">
    {{ \Carbon\Carbon::now()->format('l, F j, Y') }}
    <div class="progress-bar">
      <span>70%</span>
    </div>
    <a href="" class="c-detail-link">
      <span class="material-symbols-outlined">
        expand_circle_right
      </span>
      <span class="ms-2">More Detail</span>
    </a>
  </div>
</div>

<script>
 
</script>

