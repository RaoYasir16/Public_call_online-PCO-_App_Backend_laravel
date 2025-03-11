<?php

namespace App\Http\Controllers\API\Chat;

use App\Enums\Chat\MessageEnum;
use App\Events\MessageSentEvent;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\Chat\ChatMessageRequest;
use App\Services\ChatMessageAttachmentService;
use App\Services\ChatMessageService;
use App\Trait\TransformData;
use App\Transformers\API\ChatMessageTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ChatMessageController extends Controller
{
    use TransformData;

    /**
     * @var ChatMessageService $messageService
     */
    protected ChatMessageService $messageService;

    /**
     * @var ChatMessageAttachmentService $chatMessageAttachmentService
     */
    private ChatMessageAttachmentService $chatMessageAttachmentService;

    /**
     * @param ChatMessageService $messageService
     * @param ChatMessageAttachmentService $chatMessageAttachmentService
     */
    public function __construct(ChatMessageService $messageService, ChatMessageAttachmentService $chatMessageAttachmentService)
    {
        $this->messageService = $messageService;
        $this->chatMessageAttachmentService = $chatMessageAttachmentService;
    }

    /**
     * Get Chat Messages
     *
     * @param $chatId
     * @return JsonResponse
     */
    public function index($chatId): JsonResponse
    {
        $messages = $this->messageService->orderBy('id', 'DESC', [['chat_id', '=', $chatId]], 0, ['attachment']);
        return $this->returnJsonResponse(data: $this->transformCollection($messages, ChatMessageTransformer::class)['data'], onlyData: true);
    }

    /**
     * Store Message
     *
     * @param ChatMessageRequest $request
     * @param $chatId
     * @return JsonResponse
     */
    public function store(ChatMessageRequest $request, $chatId): JsonResponse
    {
        $requestData = $request->validated();
        $messagePayload = [
            'chat_id' => $chatId,
            'sender_id' => Auth::id(),
            'message' => $requestData['message'] ?? "",
            'is_read' => false,
            'status' => MessageEnum::SENT->value
        ];
        $message = $this->messageService->create($messagePayload);

        if (isset($requestData['file'])) {
            $path = Storage::disk('public')->put('chat/' . $chatId, $requestData['file']);
            $this->chatMessageAttachmentService->create([
                'chat_message_id' => $message->id,
                'file_path' => $path,
                'file_type' => $requestData['file']->getClientMimeType()
            ]);
        }

        $message->load('attachment');

        broadcast(new MessageSentEvent($message))->toOthers();

        return $this->returnJsonResponse(data: $this->transformModel($message, new ChatMessageTransformer())['data'], onlyData: true);
    }
}
