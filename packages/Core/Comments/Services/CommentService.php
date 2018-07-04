<?php

    namespace Czone\Core\Comments\Services;

    use Czone\Core\Comments\Models\Comment;
    use Illuminate\Database\Eloquent\Builder;

    class CommentService
    {
        /**
         * @param \Eloquent $commentable
         * @return Builder
         */
        public function getCommentsByCommentable(\Eloquent $commentable): Builder
        {
            return Comment::query()
                            ->where('commentable_id', '=', $commentable->getKey())
                            ->where('commentable_type', '=', get_class($commentable))
                            ;

        }

        /**
         * @param array $commentData
         * @return Comment
         */

        public function addComment(array $commentData)
        {
            $comment = new Comment();
            $comment->fill($commentData);
            $comment->save();

            return $comment;
        }

        /**
         * @param Comment $comment
         * @param array $commentData
         * @return Comment
         */

        public function updateComment(Comment $comment, array $commentData)
        {
            $comment->fill($commentData)->save();
            return $comment;
        }

        /**
         * @param Comment $comment
         * @return bool|null
         */
        public function deleteComment(Comment $comment)
        {
            return $comment->delete();
        }
    }