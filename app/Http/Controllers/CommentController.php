<?php

namespace App\Http\Controllers;

use App\Models\BlogComment;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewCommentNotification;
use Illuminate\Support\Facades\Log;


class CommentController extends Controller
{
    /**
     * Store a new comment
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'blog_post_id' => 'required|exists:blog_posts,id',
                'author_name' => 'required|string|max:255',
                'author_email' => 'required|email|max:255',
                'author_website' => 'nullable|url|max:255',
                'content' => 'required|string|max:2000',
                'parent_id' => 'nullable|exists:blog_comments,id',
            ]);

            $blogPost = BlogPost::findOrFail($request->blog_post_id);

            // For now, let's auto-approve all comments to test
            // You can change this back to 'pending' later
            $status = 'approved';

            $comment = BlogComment::create([
                'blog_post_id' => $request->blog_post_id,
                'user_id' => auth()->id(),
                'parent_id' => $request->parent_id,
                'author_name' => $request->author_name,
                'author_email' => $request->author_email,
                'author_website' => $request->author_website,
                'content' => $request->content,
                'status' => $status,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            // Manually update the comment count as backup
            $blogPost->increment('comments_count');

            // Send email notification to admin (wrap in try-catch to prevent blocking)
            try {
                $this->notifyAdmin($comment, $blogPost);
            } catch (\Exception $e) {
                // Log the error but don't fail the comment submission
                Log::error('Failed to send comment notification: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Comment posted successfully!',
                'comment_id' => $comment->id,
                'status' => $status,
                'new_count' => $blogPost->fresh()->comments_count
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Comment submission error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error submitting comment. Please try again.',
                'error' => $e->getMessage() // Remove this in production
            ], 500);
        }
    }

    /**
     * Approve a comment (admin function)
     */
    public function approve(BlogComment $comment)
    {
        $comment->update(['status' => 'approved']);

        return response()->json([
            'success' => true,
            'message' => 'Comment approved successfully!',
            'new_count' => $comment->post->fresh()->comments_count
        ]);
    }

    /**
     * Reject/Delete a comment (admin function)
     */
    public function reject(BlogComment $comment)
    {
        $comment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Comment deleted successfully!'
        ]);
    }

    /**
     * Like a comment
     */
    public function like(BlogComment $comment)
    {
        // Simple implementation - you might want to add proper like tracking
        return response()->json([
            'success' => true,
            'likes' => 1
        ]);
    }

    /**
     * Determine if a comment should be auto-approved
     */
    private function shouldAutoApprove(Request $request): bool
    {
        // Auto-approve if user is authenticated and trusted
        if (auth()->check()) {
            $user = auth()->user();
            
            // Auto-approve for admins
            if (isset($user->is_admin) && $user->is_admin) {
                return true;
            }
            
            // Auto-approve for users with previous approved comments
            $hasApprovedComments = BlogComment::where('author_email', $request->author_email)
                ->where('status', 'approved')
                ->exists();
                
            if ($hasApprovedComments) {
                return true;
            }
        }

        // You can add more logic here:
        // - Auto-approve based on comment content analysis
        // - Auto-approve based on user reputation
        // - Auto-approve based on domain whitelist
        
        return false; // Default to pending approval
    }

    /**
     * Send notification to admin about new comment
     */
    private function notifyAdmin(BlogComment $comment, BlogPost $blogPost)
    {
        // Send email to admin
        Mail::send('emails.new-comment', [
            'comment' => $comment,
            'blogPost' => $blogPost,
            'adminUrl' => url('/admin/blog-comments/' . $comment->id)
        ], function ($message) use ($blogPost) {
            $message->to(config('mail.admin_email', env('MAIL_FROM_ADDRESS')))
                    ->subject('New Comment on: ' . $blogPost->title);
        });
    }
}