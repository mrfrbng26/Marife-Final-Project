<!DOCTYPE html>
<html>
<head>
    <title>Marife Final Project</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #fff0f6, #ffe6f0);
            font-family: 'Segoe UI', sans-serif;
        }

        .page-wrapper {
            max-width: 1100px;
            margin: 40px auto;
        }

        .main-card {
            background: #ffffff;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border: 1px solid #ffe0ec;
        }

        .title {
            font-weight: 700;
            color: #ff4f9a;
        }

        .subtitle {
            color: #888;
            font-size: 14px;
        }

        .task-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 25px;
        }

        @media (max-width: 768px) {
            .task-container {
                grid-template-columns: 1fr;
            }
        }

        .section-card {
            background: #fff;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #ffe6f0;
            display: flex;
            flex-direction: column;
            min-height: 450px;
        }

        .section-title {
            font-weight: 600;
            margin-bottom: 12px;
        }

        .pending-title {
            color: #ff4f9a;
        }

        .completed-title {
            color: #22c55e;
        }

        .divider {
            height: 2px;
            background: linear-gradient(to right, transparent, #ffd1e3, transparent);
            margin: 10px 0 15px;
        }

        .btn-pink {
            background: linear-gradient(135deg, #ff69b4, #ff4f9a);
            color: white;
            border: none;
            border-radius: 10px;
        }

        .btn-pink:hover {
            opacity: 0.9;
            color: white;
        }

        input, textarea, select {
            border-radius: 10px !important;
            border: 1px solid #ffd1e3 !important;
        }

        input:focus, textarea:focus, select:focus {
            box-shadow: 0 0 0 0.2rem rgba(255,105,180,0.15) !important;
            border-color: #ff69b4 !important;
        }

        table tbody tr:hover {
            background: #fff5fa;
            transition: 0.2s;
        }

        /* 💖 PINK TABLE HEADER */
        .custom-thead {
    background: linear-gradient(135deg, #ff69b4, #ff4f9a) !important;
}

.custom-thead th {
    background: transparent !important;
    color: white !important;
    font-weight: 600;
    border-color: transparent !important;
}
    </style>
</head>

<body>

<div class="page-wrapper">

    <div class="main-card">

        <h2 class="text-center title"> Task Management System</h2>
        <p class="text-center subtitle">Organize tasks efficiently and beautifully</p>

        @if(session('success'))
            <div class="alert alert-success rounded-3">
                {{ session('success') }}
            </div>
        @endif

        <!-- ADD TASK -->
        <form action="/tasks" method="POST" class="mt-3">
            @csrf

            <div class="row g-2">
                <div class="col-md-3">
                    <input type="text" name="title" class="form-control" placeholder="Task Title" required>
                </div>

                <div class="col-md-3">
                    <textarea name="description" class="form-control" rows="1" placeholder="Description"></textarea>
                </div>

                <div class="col-md-2">
                    <select name="category_id" class="form-control" required>
                        <option value="">Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <input type="date" name="due_date" class="form-control" required>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-pink w-100">
                        Add Task
                    </button>
                </div>
            </div>
        </form>

        <!-- TASKS CONTAINER -->
        <div class="task-container">

            <!-- PENDING -->
            <div class="section-card">

                <h5 class="section-title pending-title">Pending Tasks</h5>
                <div class="divider"></div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="custom-thead">
                            <tr>
                                <th>Task</th>
                                <th>Due</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                        @foreach($tasks->where('status', 'Pending') as $task)
                            <tr class="{{ \Carbon\Carbon::parse($task->due_date)->isPast() ? 'table-warning' : '' }}">

                                <td>
                                    <strong>{{ $task->title }}</strong><br>
                                    <small class="text-muted">{{ $task->description }}</small>
                                </td>

                                <td>{{ $task->due_date }}</td>

                                <td class="text-center align-middle">
                                    <div class="d-flex justify-content-center gap-1">
                                        <form action="/tasks/toggle/{{ $task->id }}" method="POST">
                                            @csrf @method('PUT')
                                            <button class="btn btn-success btn-sm">Done</button>
                                        </form>

                                        <form action="/tasks/delete/{{ $task->id }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-outline-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>

                            </tr>
                        @endforeach
                        </tbody>

                    </table>
                </div>

            </div>

            <!-- COMPLETED -->
            <div class="section-card">

                <h5 class="section-title completed-title">Completed Tasks</h5>
                <div class="divider"></div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="custom-thead">
                            <tr>
                                <th>Task</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                        @foreach($tasks->where('status', 'Completed') as $task)
                            <tr class="table-light">

                                <td>
                                    <strong class="text-muted">{{ $task->title }}</strong><br>
                                    <small class="text-muted">{{ $task->description }}</small>
                                </td>

                                <td>
                                    <span class="badge bg-success">Completed</span>
                                </td>

                                <td class="text-center align-middle">
                                    <div class="d-flex justify-content-center gap-1">
                                        <form action="/tasks/toggle/{{ $task->id }}" method="POST">
                                            @csrf @method('PUT')
                                            <button class="btn btn-secondary btn-sm">Undo</button>
                                        </form>

                                        <form action="/tasks/delete/{{ $task->id }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-outline-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>

                            </tr>
                        @endforeach
                        </tbody>

                    </table>
                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>