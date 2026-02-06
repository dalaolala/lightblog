<?php

namespace App\Core;

/**
 * Markdown解析器
 * 支持基本的Markdown语法转换为HTML
 */
class MarkdownParser
{
    /**
     * 将Markdown文本转换为HTML
     */
    public static function parse(string $markdown): string
    {
        // 首先处理代码块，并添加保护标记
        $markdown = self::parseCodeBlocks($markdown);
        
        // 处理内联代码
        $markdown = self::parseInlineCode($markdown);
        
        // 处理标题
        $markdown = self::parseHeaders($markdown);
        
        // 处理粗体和斜体
        $markdown = self::parseBoldAndItalic($markdown);
        
        // 处理链接
        $markdown = self::parseLinks($markdown);
        
        // 处理图片
        $markdown = self::parseImages($markdown);
        
        // 处理列表
        $markdown = self::parseLists($markdown);
        
        // 处理引用
        $markdown = self::parseBlockquotes($markdown);
        
        // 处理水平线
        $markdown = self::parseHorizontalRules($markdown);
        
        // 处理换行和段落（需要保护代码块）
        $markdown = self::parseParagraphs($markdown);
        
        return $markdown;
    }
    
    /**
     * 解析代码块
     */
    private static function parseCodeBlocks(string $markdown): string
    {
        // 匹配 ```代码块```（支持带语言标识和不带语言标识）
        $markdown = preg_replace_callback(
            '/```(\w+)?\s*\r?\n(.*?)\r?\n```/s',
            function ($matches) {
                $language = isset($matches[1]) && !empty($matches[1]) ? $matches[1] : '';
                $code = htmlspecialchars($matches[2]); // 移除trim()，保留原始换行符
                return "\n@@@CODEBLOCKSTART@@@<pre><code" . ($language ? ' class="language-' . $language . '"' : '') . ">$code</code></pre>@@@CODEBLOCKEND@@@\n";
            },
            $markdown
        );
        
        return $markdown;
    }
    
    /**
     * 解析内联代码
     */
    private static function parseInlineCode(string $markdown): string
    {
        // 匹配 `内联代码`
        return preg_replace('/`([^`]+)`/', '<code>$1</code>', $markdown);
    }
    
    /**
     * 解析标题
     */
    private static function parseHeaders(string $markdown): string
    {
        // 匹配 # 标题
        $markdown = preg_replace('/^#\s+(.+)$/m', '<h1>$1</h1>', $markdown);
        $markdown = preg_replace('/^##\s+(.+)$/m', '<h2>$1</h2>', $markdown);
        $markdown = preg_replace('/^###\s+(.+)$/m', '<h3>$1</h3>', $markdown);
        $markdown = preg_replace('/^####\s+(.+)$/m', '<h4>$1</h4>', $markdown);
        $markdown = preg_replace('/^#####\s+(.+)$/m', '<h5>$1</h5>', $markdown);
        $markdown = preg_replace('/^######\s+(.+)$/m', '<h6>$1</h6>', $markdown);
        
        return $markdown;
    }
    
    /**
     * 解析粗体和斜体
     */
    private static function parseBoldAndItalic(string $markdown): string
    {
        // 粗体：**text** 或 __text__
        $markdown = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $markdown);
        $markdown = preg_replace('/__(.*?)__/', '<strong>$1</strong>', $markdown);
        
        // 斜体：*text* 或 _text_
        $markdown = preg_replace('/\*(.*?)\*/', '<em>$1</em>', $markdown);
        $markdown = preg_replace('/_(.*?)_/', '<em>$1</em>', $markdown);
        
        return $markdown;
    }
    
    /**
     * 解析链接
     */
    private static function parseLinks(string $markdown): string
    {
        // 匹配 [链接文本](URL)
        return preg_replace(
            '/\[([^\]]+)\]\(([^\)]+)\)/',
            '<a href="$2">$1</a>',
            $markdown
        );
    }
    
    /**
     * 解析图片
     */
    private static function parseImages(string $markdown): string
    {
        // 匹配 ![alt文本](图片URL)
        return preg_replace(
            '/!\[([^\]]*)\]\(([^\)]+)\)/',
            '<img src="$2" alt="$1">',
            $markdown
        );
    }
    
    /**
     * 解析列表
     */
    private static function parseLists(string $markdown): string
    {
        // 无序列表
        $markdown = preg_replace('/^\s*[-*+]\s+(.+)$/m', '<li>$1</li>', $markdown);
        
        // 有序列表
        $markdown = preg_replace('/^\s*\d+\.\s+(.+)$/m', '<li>$1</li>', $markdown);
        
        // 包装列表项
        $markdown = preg_replace('/(<li>.*<\/li>)+/s', '<ul>$0</ul>', $markdown);
        
        return $markdown;
    }
    
    /**
     * 解析引用块
     */
    private static function parseBlockquotes(string $markdown): string
    {
        // 匹配 > 引用
        return preg_replace('/^>\s+(.+)$/m', '<blockquote>$1</blockquote>', $markdown);
    }
    
    /**
     * 解析水平线
     */
    private static function parseHorizontalRules(string $markdown): string
    {
        // 匹配 --- 或 ***
        $markdown = preg_replace('/^\s*---\s*$/m', '<hr>', $markdown);
        $markdown = preg_replace('/^\s*\*\*\*\s*$/m', '<hr>', $markdown);
        
        return $markdown;
    }
    
    /**
     * 解析段落和换行
     */
    private static function parseParagraphs(string $markdown): string
    {
        // 先处理特殊标记，恢复代码块
        $markdown = str_replace('@@@CODEBLOCKSTART@@@', '', $markdown);
        $markdown = str_replace('@@@CODEBLOCKEND@@@', '', $markdown);
        
        // 将连续的空行转换为段落分隔
        $lines = explode("\n", $markdown);
        $result = [];
        $currentParagraph = [];
        $inCodeBlock = false;
        
        foreach ($lines as $line) {
            $trimmed = trim($line);
            
            // 检查是否进入或离开代码块
            if (strpos($line, '<pre><code') !== false) {
                $inCodeBlock = true;
                if (!empty($currentParagraph)) {
                    $result[] = '<p>' . implode("\n", $currentParagraph) . '</p>';
                    $currentParagraph = [];
                }
                $result[] = $line;
                continue;
            }
            
            if (strpos($line, '</code></pre>') !== false) {
                $inCodeBlock = false;
                $result[] = $line;
                continue;
            }
            
            // 如果在代码块中，直接添加到结果
            if ($inCodeBlock) {
                $result[] = $line;
                continue;
            }
            
            if (empty($trimmed)) {
                if (!empty($currentParagraph)) {
                    $result[] = '<p>' . implode("\n", $currentParagraph) . '</p>';
                    $currentParagraph = [];
                }
            } else {
                // 检查是否是HTML块级元素（代码块、标题等）
                if (preg_match('/^<(pre|h[1-6]|ul|ol|blockquote|hr)/', $trimmed)) {
                    if (!empty($currentParagraph)) {
                        $result[] = '<p>' . implode("\n", $currentParagraph) . '</p>';
                        $currentParagraph = [];
                    }
                    $result[] = $trimmed;
                } else {
                    $currentParagraph[] = $trimmed;
                }
            }
        }
        
        if (!empty($currentParagraph)) {
            $result[] = '<p>' . implode("\n", $currentParagraph) . '</p>';
        }
        
        return implode("\n", $result);
    }
    
    /**
     * 安全地渲染Markdown内容
     */
    public static function safeParse(string $markdown): string
    {
        $html = self::parse($markdown);
        
        // 防止XSS攻击，过滤危险的HTML标签和属性
        $html = strip_tags($html, [
            'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
            'p', 'br', 'hr',
            'strong', 'em', 'code', 'pre',
            'ul', 'ol', 'li',
            'blockquote',
            'a', 'img'
        ]);
        
        // 只允许安全的链接属性
        $html = preg_replace_callback('/<a\s+([^>]+)>/i', function($matches) {
            $attrs = $matches[1];
            // 只保留href属性，并确保链接安全
            if (preg_match('/href="([^"]+)"/i', $attrs, $hrefMatch)) {
                $href = $hrefMatch[1];
                // 确保链接以http://或https://开头，防止javascript:等协议
                if (!preg_match('/^(https?:\/\/|\/)/', $href)) {
                    $href = '#';
                }
                return '<a href="' . htmlspecialchars($href) . '" rel="noopener noreferrer">';
            }
            return '<a href="#">';
        }, $html);
        
        // 只允许安全的图片属性
        $html = preg_replace_callback('/<img\s+([^>]+)>/i', function($matches) {
            $attrs = $matches[1];
            $safeAttrs = [];
            
            if (preg_match('/src="([^"]+)"/i', $attrs, $srcMatch)) {
                $src = $srcMatch[1];
                if (preg_match('/^(https?:\/\/|\/)/', $src)) {
                    $safeAttrs[] = 'src="' . htmlspecialchars($src) . '"';
                }
            }
            
            if (preg_match('/alt="([^"]*)"/i', $attrs, $altMatch)) {
                $safeAttrs[] = 'alt="' . htmlspecialchars($altMatch[1]) . '"';
            }
            
            return '<img ' . implode(' ', $safeAttrs) . '>';
        }, $html);
        
        return $html;
    }
}