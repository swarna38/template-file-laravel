<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Blade Template</title>

    <style>
        .role{
            padding: 5px;
            border: 1px solid black;
        }
        .admin_style{
            background-color: palegoldenrod;
        }
        .General_style{
            background-color: palegreen;
        }
        .operator_style{
            background-color: papayawhip;
        }
    </style>
</head>
<body>
    <h1>home</h1>
    {!! $label !!}

    @if (isset($users) && !empty($users))
        <table>
             <thead>
                    <tr>
                        <th>SI</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Role</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $si = 1;
                    @endphp

                    @foreach ($users as $user)
                        <tr  @if($loop->first || $loop->last ) style="background: pink;" @endif>
                            <td> {{ $si++ }} </td>
                            <td> {{ $user['name']  }} </td>
                            <td> {{ $user['email']  }} </td>
                            <td> {{ $user['contact']  }} </td>
                            <td> 
                                @switch($user['role'])
                                    @case('admin')
                                        <div class="role admin_style">Admin</div>                                        
                                        @break
                                    @case('general')
                                        <div class="role General_style">General</div>                                       
                                        @break
                                    @case('operator')
                                        <div class="role operator_style">operator</div>                                       
                                        @break
                                    @default
                                        <div class="role no-role">Not a Role</div>    
                                @endswitch

                                {{-- @if ($user['role'] == 'admin')
                                    <div class="role admin_style">Admin</div>
                                @elseif($user['role'] == 'general')
                                    <div class="role General_style">General</div>
                                @elseif($user['role'] == 'operator')
                                    <div class="role operator_style">operator</div>
                                @else
                                    <div class="role no-role">Not a Role</div>
                                @endif --}}
                                
                                {{-- {{ $user['role']  }} </td> --}}
                            <td> {{ $user['status']  }} </td>

                        </tr>
                    @endforeach
                </tbody>
        </table>
    @else
        
    @endif
</body>
</html>
