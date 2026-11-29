--
-- daloRADIUS: remove the deprecated mng-rad-groups (groupcheck/groupreply) pages
--
-- Apply this script when upgrading an existing daloRADIUS installation to a
-- version that no longer ships app/operators/mng-rad-groups.php and the
-- mng-rad-groupcheck-*.php / mng-rad-groupreply-*.php pages. Groups navigation
-- links were removed in 2009 in favor of Profiles (mng-rad-profiles-*.php),
-- which manages both radgroupcheck and radgroupreply in a single interface.
--
-- Fresh installations already omit these rows from
-- contrib/db/mariadb-daloradius.sql.
--
-- This drops the pages' ACL definitions and every per-operator grant for them.
--

DELETE FROM operators_acl WHERE file IN (
    'mng_rad_groupcheck_del',
    'mng_rad_groupcheck_edit',
    'mng_rad_groupcheck_list',
    'mng_rad_groupcheck_new',
    'mng_rad_groupcheck_search',
    'mng_rad_groupreply_del',
    'mng_rad_groupreply_edit',
    'mng_rad_groupreply_list',
    'mng_rad_groupreply_new',
    'mng_rad_groupreply_search'
);

DELETE FROM operators_acl_files WHERE file IN (
    'mng_rad_groupcheck_del',
    'mng_rad_groupcheck_edit',
    'mng_rad_groupcheck_list',
    'mng_rad_groupcheck_new',
    'mng_rad_groupcheck_search',
    'mng_rad_groupreply_del',
    'mng_rad_groupreply_edit',
    'mng_rad_groupreply_list',
    'mng_rad_groupreply_new',
    'mng_rad_groupreply_search'
);
