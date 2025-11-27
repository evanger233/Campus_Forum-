<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PostPolicy
{
    /**
     * 任何人都可以查看帖子列表
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * 任何人都可以查看单个帖子
     */
    public function view(?User $user, Post $post): bool
    {
        return true;
    }

    /**
     * 只有登录用户可以创建帖子
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * 作者或管理员可以编辑
     */
    public function update(User $user, Post $post): bool
    {
        return $user->id === $post->user_id || $user->isAdmin();
    }

    /**
     * 作者或管理员可以删除
     */
    public function delete(User $user, Post $post): bool
    {
        return $user->id === $post->user_id || $user->isAdmin();
    }
}