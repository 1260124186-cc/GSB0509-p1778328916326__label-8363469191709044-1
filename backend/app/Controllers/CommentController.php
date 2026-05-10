<?php
/**
 * 评论控制器
 * 
 * 后台评论管理
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Comment;

class CommentController extends Controller
{
    private Comment $commentModel;

    public function __construct()
    {
        $this->commentModel = new Comment();
    }

    /**
     * 评论列表
     */
    public function index(): void
    {
        $page = (int) ($this->getQuery('page') ?? 1);
        $comments = $this->commentModel->getAllWithPost($page, 8);
        $flash = $this->getFlash();

        $this->renderWithLayout('comments/index', [
            'title' => '评论管理',
            'comments' => $comments,
            'flash' => $flash
        ]);
    }

    /**
     * 审核通过
     */
    public function approve(string $id): void
    {
        $commentId = (int) $id;
        $comment = $this->commentModel->find($commentId);

        if (!$comment) {
            $this->setFlash('error', '评论不存在');
            $this->redirect('/admin/comments');
        }

        $this->commentModel->approve($commentId);
        $this->setFlash('success', '评论已审核通过');
        $this->redirect('/admin/comments');
    }

    /**
     * 删除评论
     */
    public function delete(string $id): void
    {
        $commentId = (int) $id;
        $comment = $this->commentModel->find($commentId);

        if (!$comment) {
            $this->setFlash('error', '评论不存在');
            $this->redirect('/admin/comments');
        }

        $this->commentModel->delete($commentId);
        $this->setFlash('success', '评论删除成功');
        $this->redirect('/admin/comments');
    }
}
