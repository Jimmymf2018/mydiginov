SELECT a.teams_id,a.teams_name,b.dept_name,a.management_id,a.slogan_teams,e.company_id,b.dept_id,e.company_sub_name,a.facilitator_id,a.secretary_id,
a.file_dok,leader_id,a.slogan_teams,f.emp,e.company_name
,a.approve1,a.date_approve1,a.description1,a.date_approve2,a.description2,a.date_created
FROM team_list a 
LEFT JOIN employee d ON a.facilitator_id=d.employee_id OR a.secretary_id=d.employee_id oR a.leader_id=d.employee_id
left join m_dept b ON a.dept_id=b.dept_id   
LEFT JOIN company e ON e.company_id=a.company_id  
LEFT JOIN teams_sheet f ON f.teams_id=a.teams_id  
WHERE a.approve1=0 
GROUP BY a.teams_id
ORDER BY a.id ASC;


SELECT * FROM teams_sheet c   
LEFT JOIN employee e ON  c.emp=e.employee_id 
WHERE c.teams_id='2NJHZB4WG7' 
ORDER BY c.level_emp ASC;


SELECT  *  FROM  team_list b   
	LEFT JOIN company d ON b.company_id=d.company_id  
 	WHERE b.teams_id='FXP2ROCV7J' 
     ;