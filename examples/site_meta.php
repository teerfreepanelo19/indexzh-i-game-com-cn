<?php

/**
 * 站点元信息管理 - 简易描述生成器
 * 用于管理站点基础元数据，并提供描述文本生成功能
 */

class SiteMetaManager {
    private array $siteMeta;

    /**
     * 构造函数，初始化站点元信息
     * 
     * @param string $siteUrl 站点URL
     * @param string $siteName 站点名称
     * @param string $description 站点描述
     */
    public function __construct(
        string $siteUrl = 'https://indexzh-i-game.com.cn',
        string $siteName = '爱游戏',
        string $description = '爱游戏 - 专业的游戏资讯平台'
    ) {
        $this->siteMeta = [
            'url'         => $siteUrl,
            'name'        => $siteName,
            'keywords'    => ['爱游戏', '游戏资讯', '游戏评测', '游戏攻略'],
            'description' => $description,
            'author'      => 'Admin',
            'version'     => '1.0.0',
            'last_updated' => date('Y-m-d')
        ];
    }

    /**
     * 获取站点URL
     * 
     * @return string
     */
    public function getSiteUrl(): string {
        return $this->siteMeta['url'];
    }

    /**
     * 获取站点名称
     * 
     * @return string
     */
    public function getSiteName(): string {
        return $this->siteMeta['name'];
    }

    /**
     * 获取关键词列表
     * 
     * @return array
     */
    public function getKeywords(): array {
        return $this->siteMeta['keywords'];
    }

    /**
     * 获取站点描述
     * 
     * @return string
     */
    public function getDescription(): string {
        return $this->siteMeta['description'];
    }

    /**
     * 生成简短的描述文本，用于SEO或页面摘要
     * 
     * @param int $maxLength 最大字符长度（默认150）
     * @return string 生成的描述文本
     */
    public function generateShortDescription(int $maxLength = 150): string {
        $baseDesc = $this->siteMeta['description'] . '。';
        
        // 拼接关键词信息
        $keywordStr = '关键词：' . implode('、', $this->siteMeta['keywords']) . '。';
        
        // 组合完整描述
        $fullDesc = $baseDesc . '访问 ' . $this->siteMeta['url'] . ' 了解更多。' . $keywordStr;
        
        // 截断处理
        if (mb_strlen($fullDesc) > $maxLength) {
            $fullDesc = mb_substr($fullDesc, 0, $maxLength - 3) . '...';
        }
        
        return $fullDesc;
    }

    /**
     * 获取所有元数据（数组格式）
     * 
     * @return array
     */
    public function getAllMeta(): array {
        return $this->siteMeta;
    }

    /**
     * 更新描述文本
     * 
     * @param string $newDescription 新的描述
     * @return void
     */
    public function updateDescription(string $newDescription): void {
        $this->siteMeta['description'] = $newDescription;
    }
}

// 示例使用
$metaManager = new SiteMetaManager();

echo "站点名称: " . $metaManager->getSiteName() . "\n";
echo "站点URL: " . $metaManager->getSiteUrl() . "\n";
echo "站点描述: " . $metaManager->getDescription() . "\n";
echo "关键词: " . implode(', ', $metaManager->getKeywords()) . "\n";
echo "简短描述: " . $metaManager->generateShortDescription(120) . "\n";
echo "完整元数据:\n";
print_r($metaManager->getAllMeta());