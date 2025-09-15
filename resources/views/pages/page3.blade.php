@extends('layouts.app')

@section('content')
    <x-page-header pagetitle="All Posts" />

    <div class="wrapper wrapper-content">
        <div class="animated fadeInRightBig">


            <div class="row">
                <div class="col-12">
                    <div class="ibox">
                        <div class="ibox-title">
                            <h2>List of all messages.</h2>
                            <div class="ibox-tools">
                                <a href="javascript:void(0)" id="btn-add-modal" class="btn btn-info">Add Post</a>
                            </div>
                        </div>
                        <div class="ibox-content">
                            <table class="table table-bordered table-striped table-hover" id="post-table">
                                <thead>
                                    <th>ID</th>
                                    <th>TITLE</th>
                                    <th>POST</th>
                                    <th>Action</th>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                        <div class="ibox-footer">

                        </div>
                    </div>
                </div>
            </div>

            {{-- add modal start --}}
            <div class="modal inmodal" id="myAddModal" tabindex="-1" role="dialog" style="display: none;"
                aria-hidden="true">
                <div class="modal-dialog">
                    <form id="add-form">
                        <div class="modal-content animated bounceInRight">
                            <div class="modal-body">

                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <input type="text" name="title" id="title" placeholder="Title here. . ." class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <textarea class="form-control" name="story" id="story" cols="30" rows="10" placeholder="Your story here. . ."></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            {{-- add modal end --}}



            {{-- edit modal start --}}
            <div class="modal inmodal" id="myEditModal" tabindex="-1" role="dialog" style="display: none;"
                aria-hidden="true">
                <div class="modal-dialog">
                    <form id="edit-form">
                        <div class="modal-content animated bounceInRight">
                            <div class="modal-body">

                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <input type="hidden" name="id" id="id">
                                            <input type="text" name="title" id="title" placeholder="Title here. . ." class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <textarea class="form-control" name="story" id="story" cols="30" rows="10" placeholder="Your story here. . ."></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            {{-- edit modal end --}}

        </div>
    </div>
@endsection

@section('my-js')
    <script>
        $(document).ready(function() {
            load_data(); // load the data function that has the ajax request

            // delete the post start
            $("#post-table").delegate("button.b-delete", "click", function(){
                if(confirm('Are you sure you want to delete this post?')){
                        // alert($(this).attr('data-deleteid'));
                    id = $(this).attr('data-deleteid');
                    $.ajax({
                        method:'delete',
                        url: "{{ url('/api/posts') }}/"+id,
                        success:function(data){
                            load_data();
                        }
                    })
                }
                
            })
            // delete the post end

            // edit the post start
            $("#post-table").delegate("button.b-edit", "click", function(){
                $('#myEditModal').modal();
                id = $(this).attr('data-editid');
                $.ajax({
                    method: "GET",
                    url: "{{ url('/api/posts') }}/"+id,
                    success:function(data){
                        // console.log(data);
                        $("#edit-form #id").val(data.id);
                        $("#edit-form #title").val(data.title);
                        $("#edit-form #story").val(data.story);
                    }
                })
                
            })
            // edit the post end

            // update the post start
            $("#edit-form").submit(function(e){
                e.preventDefault(); // prevent the form from submitting or refreshing the page      
                id = $("#edit-form #id").val();         
                $.ajax({
                    method:"patch",
                    url: "{{ url('/api/posts') }}/"+id,
                    data: $(this).serialize(),
                    success:function(data){
                        load_data();
                        $("#myEditModal").modal('hide');
                        alert('Post updated successfully');
                    },
                    error:function(){

                    }
                })
            })
            // update the post end

            // trigger the add modal start
            $("#btn-add-modal").click(function() {
                // show the modal
                $("#myAddModal").modal();
            })
            // trigger the add modal end


            // trigger the edit modal start
            // $("#btn-edit-modal").click(function() {
            //     // show the modal
            //     $("#myEditModal").modal();
            // })
            // trigger the edit modal end

            // save the post start
            $("#add-form").click(function(e){
                e.preventDefault(); // prevent the form from submitting or refreshing the page               
                $.ajax({
                    method:"post",
                    url: "{{ url('/api/posts') }}",
                    data: $(this).serialize(),
                    success:function(data){
                        load_data();
                    },
                    error:function(){

                    }
                })
            })
            // save the post end


            function load_data(){
                // fetch data using ajax
                $.ajax({
                    // get all the posts
                    method: "GET",
                    // url to get the data
                    url: "{{ url('/api/posts') }}",
                    // if the data is successfully get
                    success: function(data) {
                        var maxLoop = data.length;
                        // alert(maxLoop);

                        // loop through the data
                        html = '';
                        for (var i = 0; i < maxLoop; i++) {
                            html += '<tr>';
                            html += '<td>' + data[i].id + '</td>';
                            html += '<td>' + data[i].title + '</td>';
                            html += '<td>' + data[i].story + '</td>';
                            html += "<td>";
                                    html += "<button type='button' data-deleteid='"+data[i].id+"' class='btn btn-danger b-delete text-white'><i class='fa fa-trash'></i></button>";
                                    html += "<button type='button' data-editid='"+data[i].id+"' class='btn btn-info b-edit'><i class='fa fa-edit'></i></button>";
                            html += "</td>";
                            html += '</tr>';
                        }

                        // display the data to the table
                        $("#post-table tbody").html(html);
                    }
                })
            }



        })
    </script>
@endsection
