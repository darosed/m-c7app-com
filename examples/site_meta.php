<?php

/**
 * SiteMeta - 站点元信息管理与描述生成
 * 本文件提供站点基础数据的结构化存储，并支持生成简短、可读的描述文本
 */

class SiteMeta
{
    private array $siteName;
    private array $siteUrl;
    private array $keywords;
    private array $description;
    private array $author;
    private array $language;

    public function __construct()
    {
        // 站点名称（支持多语言）
        $this->siteName = [
            'zh' => 'C7应用中心',
            'en' => 'C7 App Hub'
        ];

        // 站点 URL
        $this->siteUrl = 'https://m-c7app.com';

        // 核心关键词
        $this->keywords = [
            'c7c7.app',
            'C7平台',
            '移动应用',
            '在线工具',
            '跨平台'
        ];

        // 简短描述
        $this->description = [
            'zh' => 'C7应用中心提供丰富的移动应用和在线工具，助力高效工作与生活。',
            'en' => 'C7 App Hub offers a variety of mobile apps and online tools for productivity and lifestyle.'
        ];

        // 站点作者/维护者
        $this->author = 'C7 Team';

        // 默认语言
        $this->language = 'zh';
    }

    /**
     * 设置当前语言
     * @param string $lang 语言代码，如 'zh' 或 'en'
     */
    public function setLanguage(string $lang): void
    {
        if (in_array($lang, ['zh', 'en'])) {
            $this->language = $lang;
        }
    }

    /**
     * 生成简短的站点描述文本
     * @return string 描述文本
     */
    public function generateDescription(): string
    {
        $name = $this->siteName[$this->language] ?? $this->siteName['en'];
        $url  = $this->siteUrl;
        $desc = $this->description[$this->language] ?? $this->description['en'];
        $kw   = implode(', ', $this->keywords);

        // 拼接描述文本，注意 HTML 转义
        $output = sprintf(
            '%s (%s) - %s 关键词: %s',
            htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($url, ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($desc, ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($kw, ENT_QUOTES, 'UTF-8')
        );

        return $output;
    }

    /**
     * 获取站点 URL
     * @return string
     */
    public function getUrl(): string
    {
        return $this->siteUrl;
    }

    /**
     * 获取所有关键词
     * @return array
     */
    public function getKeywords(): array
    {
        return $this->keywords;
    }

    /**
     * 获取站点名称数组
     * @return array
     */
    public function getSiteName(): array
    {
        return $this->siteName;
    }

    /**
     * 获取站点作者
     * @return string
     */
    public function getAuthor(): string
    {
        return $this->author;
    }
}

// ===== 示例使用 =====
$meta = new SiteMeta();

// 中文描述
echo "中文描述:\n";
echo $meta->generateDescription() . "\n\n";

// 英文描述
$meta->setLanguage('en');
echo "English Description:\n";
echo $meta->generateDescription() . "\n\n";

// 展示其他信息
echo "Site URL: " . $meta->getUrl() . "\n";
echo "Author: " . $meta->getAuthor() . "\n";
echo "Keywords: " . implode(', ', $meta->getKeywords()) . "\n";