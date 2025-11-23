<aside class="sidebar">
    <ul>	
        <li>
            <h4>Categories</h4>
            <ul>
                <?php wp_list_categories( 'show_count=1&title_li=&hide_empty=0&exclude=1'); ?>
            </ul>
        </li>
        
        <li>
            <h4>Latest SMS</h4>
            <ul>
                <?php 
                    $recent_posts = wp_get_recent_posts(array(
                        'numberposts' => 5,
                        'post_status' => 'publish'
                    ));
                    foreach( $recent_posts as $post_item ) : 
                ?>
                <li><a href="<?php echo get_permalink($post_item['ID']) ?>"><?php echo $post_item['post_title'] ?></a></li>
                <?php endforeach; ?>
            </ul>
        </li>
        <li>
            <h4>SMS of the Day</h4>
            <ul>
                <?php 
                    $recent_posts = wp_get_recent_posts(array(
                        'numberposts' => 1,
                        'post_status' => 'publish',
                        'orderby' => 'rand'
                    ));
                    foreach( $recent_posts as $post_item ) : 
                ?>
                <li><p><?php echo $post_item['post_content'] ?></p></li>
                <?php endforeach; ?>

            </ul>
        </li>
        
        <li>
            <h4>Search site</h4>
            <ul>
                <li class="text">
                    <form method="get" class="searchform" action="<?php echo home_url( '/' ); ?>" >
                        <p><input type="text" size="30" value="" name="s" class="s" /></p>
                        <p><input type="submit" value="Search"></p>
                    </form>	
                </li>
            </ul>
        </li>
        
    </ul>
		
        </aside>
    	<div class="clear"></div>