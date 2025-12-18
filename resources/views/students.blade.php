<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
    </tr>

    @foreach($students as $key => $student)
        <tr>
            <td>{{ $key + 1 }}</td> 
            <td>{{ $student }}</td>
        </tr>
    @endforeach
</table>
