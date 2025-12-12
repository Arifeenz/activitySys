                                    <tr class="hover:bg-gray-50" data-leader-status="{{ $reg->verified_by_leader ? $reg->attendance_status : '' }}" data-user-id="{{ $reg->user_id }}">
                                        <td class="px-3 py-2 whitespace-nowrap border-r sticky left-0 bg-white z-10">
                                            <div class="text-sm font-bold text-gray-900">{{ $reg->user->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $reg->user->team ? $reg->user->team->name : '-' }}</div>
                                            @if($reg->verified_by_admin)
                                                 <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xxs font-medium bg-green-100 text-green-800">Verified</span>
                                            @endif
                                        </td>
                                        
                                        <!-- Present -->
                                        <td class="px-1 py-1 text-center status-cell">
                                            <input type="radio" id="p_{{ $reg->user_id }}" name="attendance[{{ $reg->user_id }}][status]" value="present" 
                                                {{ $reg->attendance_status === 'present' ? 'checked' : '' }}>
                                            <label for="p_{{ $reg->user_id }}" class="status-present">✓</label>
                                        </td>

                                        <!-- Absent -->
                                        <td class="px-1 py-1 text-center status-cell">
                                            <input type="radio" id="a_{{ $reg->user_id }}" name="attendance[{{ $reg->user_id }}][status]" value="absent"
                                                {{ ($reg->attendance_status === 'absent' || $reg->attendance_status === 'pending' || in_array($reg->attendance_status, ['sick_leave', 'personal_leave'])) ? 'checked' : '' }}>
                                            <label for="a_{{ $reg->user_id }}" class="status-absent">❌</label>
                                        </td>

                                        <!-- Leader Status Info -->
                                        <td class="px-3 py-2 text-xs text-gray-500">
                                            @if($reg->verified_by_leader)
                                                <div class="font-semibold text-gray-700">
                                                    @if($reg->attendance_status == 'present') มา
                                                    @elseif($reg->attendance_status == 'sick_leave') ลาป่วย
                                                    @elseif($reg->attendance_status == 'personal_leave') ลากิจ
                                                    @elseif($reg->attendance_status == 'absent') ขาด
                                                    @else {{ $reg->attendance_status }}
                                                    @endif
                                                </div>
                                                @if($reg->attendance_note)
                                                    <div class="italic text-gray-400">"{{ $reg->attendance_note }}"</div>
                                                @endif
                                            @else
                                                <span class="text-gray-300">-</span>
                                            @endif
                                        </td>

                                        <!-- Admin Note (Editable) -->
                                        <td class="px-3 py-2 flex items-center gap-2">
                                            <textarea name="attendance[{{ $reg->user_id }}][note]" rows="1" 
                                                class="w-full text-sm border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" 
                                                placeholder="Admin Note...">{{ $reg->attendance_note }}</textarea>
                                            
                                            @if(isset($can_delete) && $can_delete)
                                                <button type="button" onclick="deleteUser('{{ route('admin.attendance.remove_user', ['activity' => $reg->activity_id, 'user' => $reg->user_id]) }}', '{{ $reg->user->name }}')" class="text-red-500 hover:text-red-700 ml-1 p-1" title="ลบรายชื่อ">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
