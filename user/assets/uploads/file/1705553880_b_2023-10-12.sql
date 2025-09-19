SELECT *   FROM project_list a   
                LEFT JOIN company e ON e.company_id=a.company_id  
                WHERE  a.name =  'TES 3' ;
                
                
SELECT *,concat(d.firstname,' ',d.lastname) as sname FROM team_list a 
                    left join m_dept b on a.dept_id=b.dept_id 
                    LEFT JOIN m_jabat c ON a.jabat_id=c.jabat_id
                    LEFT JOIN users d ON a.name=d.id
                    LEFT JOIN company e ON e.company_id=a.company_id 
                    WHERE  a.user_teams =  'PSG'  
                    ORDER BY a.id ASC;
                    
SELECT *,concat(d.firstname,' ',d.lastname) as sname FROM team_list a 
									left join m_dept b on a.dept_id=b.dept_id 
									LEFT JOIN m_jabat c ON a.jabat_id=c.jabat_id
									LEFT JOIN users d ON a.name=d.id
									LEFT JOIN company e ON e.company_id=a.company_id 
									LEFT JOIN project_list f ON f.user_teams=a.user_teams
									WHERE  a.user_teams =  'PSG'  
									ORDER BY a.id ASC