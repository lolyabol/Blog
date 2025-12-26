@extends('admin.layouts.main')
@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6 d-flex align-items-center">
                    <h1 class="m-0">{{ $post->title }}</h1>
                    <a href="{{ route('admin.post.edit', $post->id) }}" class="text-success"><i class="fas fa-edit ml-3"></i></a>
                    <form action="{{ route('admin.post.delete', $post->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="border-0 bg-transparent">
                            <i class="fas fa-trash text-danger"></i>
                        </button>
                    </form>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.main.index') }}">Главная</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.post.index') }}">Посты</a></li>
                        <li class="breadcrumb-item active">{{ $post->title }}</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Информация о посте -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h4>Содержание поста:</h4>
                            <div class="post-content">
                                {!! $post->content !!}
                            </div>

                            <div class="mt-4">
                                <strong>Превью изображение:</strong><br>
                                @if($post->preview_image)
                                <img src="{{ asset('storage/' . $post->preview_image) }}" alt="Preview" class="img-fluid mt-2" style="max-width: 300px;">
                                @else
                                <p class="text-muted">Нет изображения</p>
                                @endif
                            </div>

                            <div class="mt-4">
                                <strong>Основное изображение:</strong><br>
                                @if($post->main_image)
                                <img src="{{ asset('storage/' . $post->main_image) }}" alt="Main" class="img-fluid mt-2" style="max-width: 300px;">
                                @else
                                <p class="text-muted">Нет изображения</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Детали поста -->
            <div class="row mt-3">
                <div class="col-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Информация о посте</h3>
                        </div>
                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover text-nowrap">
                                <tbody>
                                    <tr>
                                        <td><strong>ID</strong></td>
                                        <td>{{ $post->id }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Название</strong></td>
                                        <td>{{ $post->title }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Категория</strong></td>
                                        <td>{{ $post->category->title ?? 'Не указана' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Дата создания</strong></td>
                                        <td>{{ $post->created_at->format('d.m.Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Дата обновления</strong></td>
                                        <td>{{ $post->updated_at->format('d.m.Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Количество комментариев</strong></td>
                                        <td>{{ $post->comments->count() }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Теги -->
                <div class="col-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Теги</h3>
                        </div>
                        <div class="card-body">
                            @if($post->tags && $post->tags->count() > 0)
                            <div class="tags">
                                @foreach($post->tags as $tag)
                                <span class="badge badge-info mr-2">{{ $tag->title }}</span>
                                @endforeach
                            </div>
                            @else
                            <p class="text-muted">Теги не указаны</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Комментарии -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Комментарии ({{ $post->comments->count() }})</h3>
                        </div>
                        <div class="card-body">
                            @if($post->comments && $post->comments->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Комментарий</th>
                                            <th>Пользователь</th>
                                            <th>Дата</th>
                                            <th>Действия</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($post->comments as $comment)
                                        <tr>
                                            <td>{{ $comment->id }}</td>
                                            <td>{{ Str::limit($comment->message, 100) }}</td>
                                            <td>{{ $comment->user->name ?? 'Неизвестный пользователь' }}</td>
                                            <td>{{ $comment->created_at->format('d.m.Y H:i') }}</td>
                                            <td style="width: 100px;">
                                                <form action="{{ route('admin.comment.delete', $comment->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Удалить комментарий?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <p class="text-muted mb-0">Комментариев пока нет.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->
@endsection

@push('styles')
<style>
    .post-content {
        line-height: 1.6;
        font-size: 16px;
    }

    .post-content img {
        max-width: 100%;
        height: auto;
    }

    .tags {
        margin-bottom: 10px;
    }
</style>
@endpush