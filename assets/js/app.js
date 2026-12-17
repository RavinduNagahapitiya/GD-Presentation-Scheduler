function addMemberRow(containerId='members') {
    const container = document.getElementById(containerId);
    if (!container) return;
    const row = document.createElement('div');
    row.className = 'member-row';
    row.innerHTML = '<input name="member_name[]" required maxlength="120" placeholder="Member name"><input name="university_id[]" required maxlength="40" placeholder="University ID"><button type="button" class="add-member" onclick="this.parentElement.remove()">Remove</button>';
    container.appendChild(row);
}
