<article class="card">
  @if (!empty($resource['CourseImage']))
    <img src="uploads/{{ rawurlencode($resource['CourseImage']) }}" alt="{{ $resource['CourseTitle'] }}">
  @endif
  <h3>{{ $resource['CourseTitle'] }}</h3>
  <p>{{ $resource['CourseDescription'] }}</p>
  <p>{{ $resource['CourseLevel'] }}</p>
  <a href="edit.php?id={{ (int) $resource['CourseID'] }}">Edit</a>
  <a href="delete.php?id={{ (int) $resource['CourseID'] }}">Delete</a>
</article>
