SELECT *,CONCAT(a.firstname,' ',a.lastname) as name FROM users a INNER JOIN m_dept b ON a.dept=b.dept_id
order by CONCAT(a.firstname,' ',a.lastname) ASC;

SELECT *,CONCAT(a.firstname,' ',a.lastname) as name FROM users a INNER JOIN team_list b 
WHERE b.jabat_id = '201' order by CONCAT(a.firstname,' ',a.lastname) asc 