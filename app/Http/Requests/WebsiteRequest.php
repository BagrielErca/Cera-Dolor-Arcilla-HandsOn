<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WebsiteRequest extends FormRequest
{
    public const BLOG_TAGS = [
        '#Trending',
        '#Controversial',
        '#EyeOpening',
        '#Funny',
        '#Personal',
        '#Informative',
        '#Coding',
        '#Technology',
        '#Lifestyle',
        '#Travel',
        '#Food',
    ];

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if ($this->routeIs('web.submit') || $this->routeIs('website.update')) {
            return [
                'name' => ['required', 'string', 'min:2', 'max:45'],
                'email' => ['required', 'email', 'ends_with:.com', 'max:45'],
                'status' => ['required', 'integer', 'exists:statuses,Id'],
            ];
        }

        if ($this->routeIs('blog.submit') || $this->routeIs('blogs.update')) {
            $rules = [
                'author' => ['required', 'integer', 'exists:busers,user_id'],
                'title' => ['required', 'string', 'max:45'],
                'description' => ['required', 'string', 'max:45'],
                'body' => ['required', 'string', 'max:1000'],
                'category_id' => ['required', 'integer', 'exists:categories,id'],
            ];

            $rules['tags'] = ['sometimes', 'array', 'max:5'];
            $rules['tags.*'] = ['string', Rule::in(self::BLOG_TAGS)];

            return $rules;
        }

        if ($this->routeIs('blogs.comments.store')) {
            return [
                'user_id' => ['required', 'integer', 'exists:busers,user_id'],
                'body' => ['required', 'string', 'max:1000'],
            ];
        }

        return [];
    }
}
