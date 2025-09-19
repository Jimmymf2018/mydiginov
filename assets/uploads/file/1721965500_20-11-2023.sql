SELECT * FROM team_list  a 
LEFT JOIN employee b
ON a.facilitator_id = b.employee_id
LEFT JOIN m_dept c ON a.dept_id=c.dept_id
WHERE  a.teams_id='7P051HEBD8';



SELECT * FROM team_list a 
LEFT JOIN employee d ON a.facilitator_id=d.employee_id OR a.secretary_id=d.employee_id oR a.leader_id=d.employee_id
left join m_dept b ON a.dept_id=b.dept_id  
LEFT JOIN company e ON e.company_id=a.company_id  
GROUP BY a.teams_id
ORDER BY a.id ASC ;

SELECT * FROM (SELECT * FROM employee) a
LEFT JOIN team_list d ON d.facilitator_id=a.employee_id OR d.secretary_id=a.employee_id oR d.leader_id=a.employee_id
left join m_dept b ON d.dept_id=b.dept_id  
LEFT JOIN company e ON e.company_id=d.company_id  
GROUP BY d.teams_id
ORDER BY d.id ASC ;