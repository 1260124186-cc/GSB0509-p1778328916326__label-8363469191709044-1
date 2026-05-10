<?php
/**
 * 文章控制器
 * 
 * 后台文章管理 CRUD
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Post;
use App\Models\Category;

class PostController extends Controller
{
    private Post $postModel;
    private Category $categoryModel;

    public function __construct()
    {
        $this->postModel = new Post();
        $this->categoryModel = new Category();
    }

    /**
     * 文章列表
     */
    public function index(): void
    {
        $page = (int) ($this->getQuery('page') ?? 1);
        $posts = $this->postModel->getAllWithDetails($page, 8);
        $flash = $this->getFlash();

        $this->renderWithLayout('posts/index', [
            'title' => '文章管理',
            'posts' => $posts,
            'flash' => $flash
        ]);
    }

    /**
     * 创建文章表单
     */
    public function create(): void
    {
        $categories = $this->categoryModel->all();

        $this->renderWithLayout('posts/create', [
            'title' => '新建文章',
            'categories' => $categories
        ]);
    }

    /**
     * 存储文章
     */
    public function store(): void
    {
        $title = trim($this->getPost('title', ''));
        $content = $this->getPost('content', '');
        $categoryId = (int) $this->getPost('category_id', 0);
        $tags = trim($this->getPost('tags', ''));
        $status = $this->getPost('status', 'draft');

        // 验证
        if (empty($title)) {
            $this->setFlash('error', '文章标题不能为空');
            $this->redirect('/admin/posts/create');
        }

        // 生成摘要
        $excerpt = mb_substr(strip_tags($content), 0, 200);

        $this->postModel->create([
            'user_id' => $_SESSION['user_id'],
            'category_id' => $categoryId ?: null,
            'title' => $title,
            'content' => $content,
            'excerpt' => $excerpt,
            'tags' => $tags ?: null,
            'status' => $status
        ]);

        $this->setFlash('success', '文章创建成功');
        $this->redirect('/admin/posts');
    }

    /**
     * 编辑文章表单
     */
    public function edit(string $id): void
    {
        $post = $this->postModel->find((int) $id);

        if (!$post) {
            $this->setFlash('error', '文章不存在');
            $this->redirect('/admin/posts');
        }

        $categories = $this->categoryModel->all();

        $this->renderWithLayout('posts/edit', [
            'title' => '编辑文章',
            'post' => $post,
            'categories' => $categories
        ]);
    }

    /**
     * 更新文章
     */
    public function update(string $id): void
    {
        $postId = (int) $id;
        $post = $this->postModel->find($postId);

        if (!$post) {
            $this->setFlash('error', '文章不存在');
            $this->redirect('/admin/posts');
        }

        $title = trim($this->getPost('title', ''));
        $content = $this->getPost('content', '');
        $categoryId = (int) $this->getPost('category_id', 0);
        $tags = trim($this->getPost('tags', ''));
        $status = $this->getPost('status', 'draft');

        if (empty($title)) {
            $this->setFlash('error', '文章标题不能为空');
            $this->redirect('/admin/posts/' . $postId . '/edit');
        }

        $excerpt = mb_substr(strip_tags($content), 0, 200);

        $this->postModel->update($postId, [
            'category_id' => $categoryId ?: null,
            'title' => $title,
            'content' => $content,
            'excerpt' => $excerpt,
            'tags' => $tags ?: null,
            'status' => $status
        ]);

        $this->setFlash('success', '文章更新成功');
        $this->redirect('/admin/posts');
    }

    /**
     * 删除文章
     */
    public function delete(string $id): void
    {
        $postId = (int) $id;
        $post = $this->postModel->find($postId);

        if (!$post) {
            $this->setFlash('error', '文章不存在');
            $this->redirect('/admin/posts');
        }

        $this->postModel->delete($postId);
        $this->setFlash('success', '文章删除成功');
        $this->redirect('/admin/posts');
    }

    /**
     * 批量删除文章
     */
    public function batchDelete(): void
    {
        $ids = $this->getPost('ids', []);

        if (!is_array($ids) || empty($ids)) {
            $this->setFlash('error', '请先选择要删除的文章');
            $this->redirect('/admin/posts');
        }

        $deleted = 0;
        foreach ($ids as $id) {
            $postId = (int) $id;
            if ($postId > 0 && $this->postModel->find($postId)) {
                $this->postModel->delete($postId);
                $deleted++;
            }
        }

        $this->setFlash('success', '已删除 ' . $deleted . ' 篇文章');
        $this->redirect('/admin/posts');
    }
}
