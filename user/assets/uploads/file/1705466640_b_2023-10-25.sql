SELECT *  FROM management a left JOIN
team_list b ON a.management_id=b.management_id
WHERE b.user_teams ='TIM HORE';

SELECT *,concat(d.firstname,' ',d.lastname) as sname,f.name AS projectname,d.id AS id_leader  FROM team_list a 
				left join m_dept b on a.dept_id=b.dept_id 
				LEFT JOIN m_jabat c ON a.jabat_id=c.jabat_id
				LEFT JOIN users d ON a.name=d.id
				LEFT JOIN company e ON e.company_id=a.company_id 
				LEFT JOIN project_list f ON f.user_teams=a.user_teams
				WHERE  f.id =  '19'  
				ORDER BY a.id ASC