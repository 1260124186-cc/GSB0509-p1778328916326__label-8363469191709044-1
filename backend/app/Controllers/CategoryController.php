<?php
/**
 * 分类控制器
 * 
 * 后台分类管理 CRUD
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    private Category $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new Category();
    }

    /**
     * 分类列表
     */
    public function index(): void
    {
        $page = (int) ($this->getQuery('page') ?? 1);
        $categories = $this->categoryModel->getPagedWithCount($page, 8);
        $flash = $this->getFlash();

        $this->renderWithLayout('categories/index', [
            'title' => '分类管理',
            'categories' => $categories,
            'flash' => $flash
        ]);
    }

    /**
     * 创建分类表单
     */
    public function create(): void
    {
        $this->renderWithLayout('categories/create', [
            'title' => '新建分类'
        ]);
    }

    /**
     * 存储分类
     */
    public function store(): void
    {
        $name = trim($this->getPost('name', ''));

        if (empty($name)) {
            $this->setFlash('error', '分类名称不能为空');
            $this->redirect('/admin/categories/create');
        }

        // 检查是否已存在
        if ($this->categoryModel->findByName($name)) {
            $this->setFlash('error', '分类名称已存在');
            $this->redirect('/admin/categories/create');
        }

        $this->categoryModel->create(['name' => $name]);
        $this->setFlash('success', '分类创建成功');
        $this->redirect('/admin/categories');
    }

    /**
     * 编辑分类表单
     */
    public function edit(string $id): void
    {
        $category = $this->categoryModel->find((int) $id);

        if (!$category) {
            $this->setFlash('error', '分类不存在');
            $this->redirect('/admin/categories');
        }

        $this->renderWithLayout('categories/edit', [
            'title' => '编辑分类',
            'category' => $category
        ]);
    }

    /**
     * 更新分类
     */
    public function update(string $id): void
    {
        $categoryId = (int) $id;
        $category = $this->categoryModel->find($categoryId);

        if (!$category) {
            $this->setFlash('error', '分类不存在');
            $this->redirect('/admin/categories');
        }

        $name = trim($this->getPost('name', ''));

        if (empty($name)) {
            $this->setFlash('error', '分类名称不能为空');
            $this->redirect('/admin/categories/' . $categoryId . '/edit');
        }

        // 检查是否与其他分类重名
        $existing = $this->categoryModel->findByName($name);
        if ($existing && $existing['id'] != $categoryId) {
            $this->setFlash('error', '分类名称已存在');
            $this->redirect('/admin/categories/' . $categoryId . '/edit');
        }

        $this->categoryModel->update($categoryId, ['name' => $name]);
        $this->setFlash('success', '分类更新成功');
        $this->redirect('/admin/categories');
    }

    /**
     * 删除分类
     */
    public function delete(string $id): void
    {
        $categoryId = (int) $id;
        $category = $this->categoryModel->find($categoryId);

        if (!$category) {
            $this->setFlash('error', '分类不存在');
            $this->redirect('/admin/categories');
        }

        // 将该分类下文章设置为未分类，避免归属问题
        $this->categoryModel->clearPostsCategory($categoryId);
        $this->categoryModel->delete($categoryId);
        $this->setFlash('success', '分类删除成功');
        $this->redirect('/admin/categories');
    }
}
