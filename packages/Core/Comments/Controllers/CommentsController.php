<?php

    namespace Czone\Core\Comments\Controllers;

    use App\Http\Controllers\Controller;
    use Czone\Core\Api\CrudControllerTrait;
    use Czone\Core\Comments\Services\CommentService;
    use Czone\Core\Tasks\Models\Task;
    use Czone\Core\Comments\Requests\CommentRequest;
    use Czone\Core\Comments\Models\Comment;

    class CommentsController extends Controller
    {
        use CrudControllerTrait;
    }