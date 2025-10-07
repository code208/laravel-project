<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management</title>
<link rel="stylesheet" href="/css/list.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Student List</h1>
            <p>Manage your students efficiently</p>
        </div>

        <div class="controls">
            <form action="search" method="get" class="search-form">
                <div class="search-container">
                    <input type="text" placeholder="Search with name" name="search" value="{{@$search}}" class="search-input"/>
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>
            </form>

            <form action="{{ url('delete-multi') }}" method="post" class="bulk-form">
                @csrf
                <div class="bulk-actions">
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete selected students?')">Delete Selected</button>
                    <span class="selected-info">Select students to delete multiple</span>
                </div>

                <div class="table-wrapper">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>
                                    <input type="checkbox" id="selectAll" class="checkbox" onchange="toggleAll()">
                                    <label for="selectAll">Select</label>
                                </th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Created</th>
                                <th>Operations</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                            <tr class="student-row">
                                <td>
                                    <input type="checkbox" name="ids[]" value="{{$student->id}}" class="student-checkbox">
                                </td>
                                <td class="student-name">{{$student->name}}</td>
                                <td class="student-email">{{$student->email}}</td>
                                <td class="student-phone">{{$student->phone}}</td>
                                <td class="student-date">{{$student->created_at}}</td>
                                <td class="actions">
                                    
                                    <a href="{{'edit/'.$student->id}}" class="btn btn-sm btn-success">Edit</a>
       
                                        <a href="{{'view/'.$student->id}}" class="btn btn-sm btn-success">View</a>


                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                      <div class="pagination-wrapper">
            {{ $students->links() }}
        </div>
                </div>
            </form>
        </div>
    </div>
<script src="/js/list.js"></script>
</body>
</html>