<?php
namespace App\Services;

/** Lỗi khi gọi Binance: message là câu tiếng Việt hiển thị cho người dùng (không chứa khóa). */
class BinanceLoi extends \RuntimeException
{
    public function __construct(string $msg, public int $maHttp = 0, public ?int $maBinance = null)
    {
        parent::__construct($msg);
    }
}
