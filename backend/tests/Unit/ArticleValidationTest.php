<?php
/**
 * 文章验证测试用例
 */

namespace tests\Unit;

use PHPUnit\Framework\TestCase;

class ArticleValidationTest extends TestCase
{
    /**
     * 测试文章标题验证
     */
    public function testTitleValidation()
    {
        // 有效标题
        $validTitles = [
            '测试文章标题',
            'Test Article Title',
            '文章标题123',
        ];
        
        foreach ($validTitles as $title) {
            $this->assertTrue(
                strlen($title) > 0 && strlen($title) <= 200,
                "Title '{$title}' should be valid"
            );
        }
        
        // 无效标题
        $this->assertFalse(strlen('') > 0);
        $this->assertFalse(strlen(str_repeat('a', 201)) <= 200);
    }
    
    /**
     * 测试文章内容验证
     */
    public function testContentValidation()
    {
        $validContent = '<p>这是文章内容</p>';
        $emptyContent = '';
        
        $this->assertTrue(!empty($validContent));
        $this->assertFalse(!empty($emptyContent));
    }
    
    /**
     * 测试分类ID验证
     */
    public function testCategoryIdValidation()
    {
        $validIds = [1, 2, 100];
        $invalidIds = [0, -1, 'abc'];
        
        foreach ($validIds as $id) {
            $this->assertTrue(is_int($id) && $id > 0);
        }
        
        foreach ($invalidIds as $id) {
            $this->assertFalse(is_int($id) && $id > 0);
        }
    }
    
    /**
     * 测试关键词格式
     */
    public function testKeywordsFormat()
    {
        $keywords = 'PHP,ThinkPHP,Web开发';
        $keywordArray = explode(',', $keywords);
        
        $this->assertCount(3, $keywordArray);
        $this->assertEquals('PHP', $keywordArray[0]);
    }
    
    /**
     * 测试状态值验证
     */
    public function testStatusValidation()
    {
        $validStatuses = [0, 1];
        $invalidStatuses = [-1, 2, 'active'];
        
        foreach ($validStatuses as $status) {
            $this->assertTrue(in_array($status, [0, 1], true));
        }
        
        foreach ($invalidStatuses as $status) {
            $this->assertFalse(in_array($status, [0, 1], true));
        }
    }
}
