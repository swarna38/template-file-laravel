<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Blade Template</title>
</head>
<body>
    <h1>home</h1>
    {!! $label !!}

        @if ((isset($users) && !empty($users)))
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
                    <?php
                    $si = 1;
                        foreach($users as $user){
                    ?>
                        <tr>
                            <td> {{ $si++ }} </td>
                            <td> {{ $user['name']  }} </td>
                            <td> {{ $user['email']  }} </td>
                            <td> {{ $user['contact']  }} </td>
                            <td> {{ $user['role']  }} </td>
                            <td> {{ $user['status']  }} </td>

                        </tr>
                    <?php } ?>
                </tbody>

            </table>
        @else
            Not found
        @endif

            

    
</body>
</html>
